<?php

namespace Controller;

use Doctrine\ORM\EntityManagerInterface;
use Model\Track;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;

class TestController
{
    public function __construct(
        private readonly MessageBusInterface $messageBus,
        private readonly EntityManagerInterface $entityManager,
    )
    {}

    public function get(): JsonResponse
    {
        $currencies = $this->entityManager->getRepository(Track::class)
            ->findAll();

        $response = [];
        if ($currencies) {
            foreach ($currencies as $currency) {
                $response[] = [
                    'id' => $currency->getId(),
                    'referenceId' => $currency->getReferenceId(),
                    'zoom' => $currency->getZoom() ?? 0,
                    'priceScale' => $currency->getPriceScale() ?? 0,
                    'amountScale' => $currency->getAmountScale() ?? 0,
                    'liquidityRange' => $currency->getLiquidityRange() ?? 0,
                    'projectedCapitalAllocation' => $currency->getProjectedCapitalAllocation() ?? 0,
                    'projectedAverageReturn' => $currency->getProjectedAverageReturn() ?? 0,
                ];
            }
        }

        return new JsonResponse($response);
    }

    public function getOne(Request $request): JsonResponse
    {
        $currency = $this->entityManager->getRepository(Track::class)
            ->findOneBy([
                'referenceId' => $request->get('referenceId'),
            ]);

        $response = [];
        if ($currency) {
            $response = [
                'id' => $currency->getId(),
                'referenceId' => $currency->getReferenceId(),
                'zoom' => $currency->getZoom() ?? 0,
                'priceScale' => $currency->getPriceScale() ?? 0,
                'amountScale' => $currency->getAmountScale() ?? 0,
                'liquidityRange' => $currency->getLiquidityRange() ?? 0,
                'projectedCapitalAllocation' => $currency->getProjectedCapitalAllocation() ?? 0,
                'projectedAverageReturn' => $currency->getProjectedAverageReturn() ?? 0,
            ];
        }

        return new JsonResponse($response);
    }

    public function update(Request $request): JsonResponse
    {
        $currenciesData = $request->toArray();
        if ($currenciesData) {
            foreach ($currenciesData as $currencyData) {
                $currency = $this->entityManager->getRepository(Track::class)
                    ->findOneBy([
                        'id' => $currencyData['id']
                    ]);
                $currency
                    ->setZoom($currencyData['zoom'])
                    ->setPriceScale($currencyData['priceScale'])
                    ->setAmountScale($currencyData['amountScale'])
                    ->setLiquidityRange($currencyData['liquidityRange']);

            }
            $this->entityManager->flush();
        }

        $currencies = $this->entityManager->getRepository(Track::class)
            ->findAll();

        $response = [];

        if ($currencies) {
            foreach ($currencies as $currency) {
                $response[] = [
                    'id' => $currency->getId(),
                    'referenceId' => $currency->getReferenceId(),
                    'zoom' => $currency->getZoom() ?? 0,
                    'priceScale' => $currency->getPriceScale() ? $currency->getPriceScale() : 0,
                    'amountScale' => $currency->getAmountScale() ? $currency->getAmountScale() : 0,
                    'liquidityRange' => $currency->getLiquidityRange() ?? 0,
                    'projectedCapitalAllocation' => $currency->getProjectedCapitalAllocation() ?? 0,
                    'projectedAverageReturn' => $currency->getProjectedAverageReturn() ?? 0,
                ];
            }
        }

        return new JsonResponse($response);
    }

    /*public function benchmarkOne(Request $request): JsonResponse
    {
        $currency = $this->entityManager->getRepository(Track::class)
            ->findOneBy([
                'referenceId' => $request->get('currencyId'),
            ]);

        if ($currency) {
            $interval = $request->query->get('interval');
            $report = $this->currencyBarManager->benchmark($currency, $interval);

            return new JsonResponse($report);
        }

        return new JsonResponse();
    }*/

    /*public function benchmarkAll(Request $request): JsonResponse
    {
        $currencies = $this->entityManager->getRepository(Track::class)
            ->findAll();

        if ($currencies) {

            foreach ($currencies as $currency) {
                $this->messageBus->dispatch(new BenchmarkCurrencyMessage($currency->getId(), 1440));
            }
        }

        return new JsonResponse();
    }*/
}
