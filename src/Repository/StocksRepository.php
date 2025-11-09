<?php

namespace App\Repository;

use App\Entity\Stocks;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Stocks>
 */
class StocksRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stocks::class);
    }

    public function findLowStockProducts(int $threshold = 5): array
{
    return $this->createQueryBuilder('s')
        ->select('p.name, p.totalStocks') 
        ->join('s.product', 'p')
        ->andWhere('p.totalStocks <= :threshold')
        ->groupBy('p.id')
        ->setParameter('threshold', $threshold)
        ->getQuery()
        ->getResult();
}

}
