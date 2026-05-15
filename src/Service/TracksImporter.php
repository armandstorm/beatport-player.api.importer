<?php

namespace Service;

use Event\Message\CreateTrackMessage;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Throwable;
use DateInterval;
use DateTimeImmutable;

class TracksImporter
{
    private Client $httpClient;

    public function __construct(
        private LoggerInterface $logger,
        private MessageBusInterface $eventEmitter,
    )
    {
        $this->httpClient = new Client([
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
                'Referer' => 'https://example.com/',
            ],
            'cookies' => true,
            'allow_redirects' => true,
        ]);
    }

    public function import(int $categoryId, string $releaseDateFrom, string $releaseDateTo): void
    {
        $periods = $this->generatePeriods(new DateTimeImmutable($releaseDateFrom), new DateTimeImmutable($releaseDateTo));
        $links = $this->getCategoriesLinks();
        $link = $links[$categoryId];

        if ($periods) {
            foreach ($periods as $period) {
                for ($page = 1; $page <= 1000; $page++) {
                    $pageLink = $this->generateLink($link, $page, $period['from']->format('Y-m-d'), $period['to']->format('Y-m-d'));
                    echo $pageLink;
                    echo "\n";

                    try {
                        $tracks = $this->extractContents($pageLink);
                        
                        if ($tracks) {
                            $this->processTracks($tracks);
                        } else {
                            break;
                        }
                    } catch (Throwable $e) {
                        $this->logger->error($e);
                        break;
                    }
                }
            }
        }
    }

    private function processTracks(array $tracks): void
    {
        if ($tracks) {
            foreach ($tracks as $track) {
                $artists = [];

                if ($track['artists']) {
                    foreach ($track['artists'] as $artist) {
                        $artists[] = [
                            'id' => $artist['id'],
                            'name' => $artist['name'],
                        ];
                    }
                }

                if ($track['remixers']) {
                    foreach ($track['remixers'] as $artist) {
                        $artists[] = [
                            'id' => $artist['id'],
                            'name' => $artist['name'],
                        ];
                    }
                }

                $label = [];

                if ($track['release']) {
                    if ($track['release']['label']) {
                        $label = [
                            'id' => $track['release']['label']['id'],
                            'name' => $track['release']['label']['name'],
                        ];
                    }
                }

                $trackComposite = [
                    'id' => $track['id'],
                    'releaseDate' => $track['publish_date'],
                    'name' => $track['name'],
                    'type' => $track['mix_name'],
                    'sampleUrl' => $track['sample_url'] ?? null,
                    'imageUrl' => $track['image']['uri'] ?? null,
                    'artists' => $artists,
                    'label' => $label,
                ];

                $this->eventEmitter->dispatch(new CreateTrackMessage($trackComposite));
            }
        }

/*
                $this->messenger->dispatch(new AddTrackMessage([
                    'id' => $track['id'],
                    'releaseDate' => $track['publish_date'],
                    'length' => $track['length_ms'],
                    'lengthFormatted' => $track['length'],
                    'name' => $track['name'],
                    'edition' => $track['mix_name'],
                    'bpm' => $track['bpm'],
                    'camelotKey' => $track['key']['camelot_number'] . $track['key']['camelot_letter'],
                    'imageUrl' => $track['image']['uri'] ?? null,
                    'sampleUrl' => $track['sample_url'] ?? null,
                    'recordLabel' => $recordLabel ?? null,
                    'genres' => isset($genre) ? [ $genre ] : [],
                    'artists' => $artists,
                ]));
            }
        }*/
    }

    private function extractContents(string $link): array
    {
        $request = $this->httpClient->get($link);
        $contents = $request->getBody()->getContents();

        preg_match('/NEXT_DATA[^>]*>([^<]*)</im', $contents, $results);
        if ($results[1]) {
            $results = $results[1];
            $results = json_decode($results, true);
            if (is_array($results)) {
                if ($results['props'] && $results['props']['pageProps'] && $results['props']['pageProps']['dehydratedState']
                    && $results['props']['pageProps']['dehydratedState']['queries'] && $results['props']['pageProps']['dehydratedState']['queries'][1]) {
                    $results = $results['props']['pageProps']['dehydratedState']['queries'][1];
                    if ($results['state'] && $results['state']['data'] && $results['state']['data']['results']) {
                        return $results['state']['data']['results'];
                    }
                }
            }
        }

        return [];
    }

    private function generateLink(string $link, int $page, string $startDate, string $endDate): string
    {
        return "$link?page=$page&publish_date=$startDate%3A$endDate";
    }

    private function generatePeriods(DateTimeImmutable $releaseDateFrom, DateTimeImmutable $releaseDateTo): array
    {
        $periods = [];

        while ($releaseDateTo > $releaseDateFrom) {
            $period = [
                'from' => $releaseDateFrom,
                'to' => ($releaseDateFrom->add(new DateInterval('P7D')) > $releaseDateTo) ? $releaseDateTo : $releaseDateFrom->add(new DateInterval('P7D'))
            ];
            $periods[] = $period;
            $releaseDateFrom = $releaseDateFrom->add(new DateInterval('P7D'));
        }

        return $periods;
    }

    private function getCategoriesLinks(): array
    {
        return [
            'https://www.beatport.com/genre/140-deep-dubstep-grime/95/tracks',
            'https://www.beatport.com/genre/afro-house/89/tracks',
            'https://www.beatport.com/genre/amapiano/98/tracks',
            'https://www.beatport.com/genre/ambient-experimental/100',
            'https://www.beatport.com/genre/bass-club/85/tracks',
            'https://www.beatport.com/genre/bass-house/91/tracks',
            'https://www.beatport.com/genre/brazilian-funk/101',
            'https://www.beatport.com/genre/breaks-breakbeat-uk-bass/9/tracks',
            'https://www.beatport.com/genre/dance-electro-pop/39/tracks',
            'https://www.beatport.com/genre/deep-house/12/tracks',
            'https://www.beatport.com/genre/dj-tools-acapellas/16',
            'https://www.beatport.com/genre/downtempo/63',
            'https://www.beatport.com/genre/drum-bass/1/tracks',
            'https://www.beatport.com/genre/dubstep/18/tracks',
            'https://www.beatport.com/genre/electro-classic-detroit-modern/94/tracks',
            'https://www.beatport.com/genre/electronica/3/tracks',
            'https://www.beatport.com/genre/funky-house/81/tracks',
            'https://www.beatport.com/genre/hard-dance-hardcore/8/tracks',
            'https://www.beatport.com/genre/hard-techno/2/tracks',
            'https://www.beatport.com/genre/house/5/tracks',
            'https://www.beatport.com/genre/indie-dance/37/tracks',
            'https://www.beatport.com/genre/jackin-house/97/tracks',
            'https://www.beatport.com/genre/mainstage/96/tracks',
            'https://www.beatport.com/genre/melodic-house-techno/90/tracks',
            'https://www.beatport.com/genre/minimal-deep-tech/14/tracks',
            'https://www.beatport.com/genre/nu-disco-disco/50/tracks',
            'https://www.beatport.com/genre/organic-house-downtempo/93/tracks',
            'https://www.beatport.com/genre/progressive-house/15/tracks',
            'https://www.beatport.com/genre/psy-trance/13/tracks',
            'https://www.beatport.com/genre/tech-house/11/tracks',
            'https://www.beatport.com/genre/techno-peak-time-driving/6/tracks',
            'https://www.beatport.com/genre/techno-raw-deep-hypnotic/92/tracks',
            'https://www.beatport.com/genre/trance/7/tracks',
            'https://www.beatport.com/genre/trance-raw-deep-hypnotic/99/tracks',
            'https://www.beatport.com/genre/trap-wave/38/tracks',
            'https://www.beatport.com/genre/uk-garage-bassline/86/tracks',
        ];
    }
}
