<?php

namespace App\Controller;

use App\Entity\Stocks;
use App\Form\StocksType;
use App\Repository\ProductRepository;
use App\Repository\StocksRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/stocks')]
final class StocksController extends AbstractController
{
    #[Route('/', name: 'app_stocks_index', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        
        return $this->render('stocks/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/new/{productId}', name: 'app_stocks_new', methods: ['GET', 'POST'])]
    public function new(
        int $productId,
        Request $request,
        EntityManagerInterface $entityManager,
        ProductRepository $productRepository,
        StocksRepository $stocksRepository
    ): Response {
       
        $product = $productRepository->find($productId);

        if (!$product) {
            throw $this->createNotFoundException('The product does not exist');
        }

        
        $stock = new Stocks();
        $stock->setProduct($product);

    
        $form = $this->createForm(StocksType::class, $stock);
        $form->handleRequest($request);

    
        if ($form->isSubmitted() && $form->isValid()) {
            
            if (!$stock->getDate()) {
                $stock->setDate(new \DateTimeImmutable());
            }

           
            $stock->setName($product->getName());
            $stock->setSize($product->getSize());

            $quantityAdded = $stock->getQuantity();
            $currentTotal = $product->getTotalStocks() ?? 0;
            $newTotal = $currentTotal + $quantityAdded;

            $stock->setStocks($quantityAdded); 
            $product->setTotalStocks($newTotal);

           
            $entityManager->persist($stock);
            $entityManager->persist($product);
            $entityManager->flush();

          
            $this->addFlash(
                'success',
                'Stock for "' . $product->getName() . '" successfully updated! New Total: ' . $newTotal
            );

          
            return $this->redirectToRoute('app_stocks_new', ['productId' => $productId]);
        }

       
        $historicalStocks = $stocksRepository->findBy(
            ['product' => $product],
            ['date' => 'DESC'] 
        );

      
        return $this->render('stocks/new.html.twig', [
            'form' => $form->createView(),
            'product' => $product,
            'historicalStocks' => $historicalStocks,
        ]);
    }
}
