<?php

namespace App\Controller;

#use App\Repository\ProductRepository;
#use App\Repository\StocksRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;



class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        return new Response('<h1>Welcome to the Dashboard! (Protected Area)</h1>');
    }

/*class DashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_dashboard')]
    public function index(ProductRepository $productRepository, StocksRepository $stocksRepository): Response
    {
        $totalProducts = $productRepository->countProducts(); 
        $totalDailySales = '0.00'; 
        $totalUsers = 0;           
        $totalOrders = 0;           
        $pendingTasks = 0;          
        $monthlySales = '0.00';   


        $lowStocks = $stocksRepository->findLowStockProducts(5);

        return $this->render('dashboard/dashboard.html.twig', [
            'total_products'      => $totalProducts, 
            'total_daily_sales'   => $totalDailySales,
            'total_users'         => $totalUsers,
            'total_orders'        => $totalOrders,
            'pending_tasks'       => $pendingTasks,
            'monthly_sales'       => $monthlySales,
            'low_stocks'          => $lowStocks, 
        ]);
    }*/
}
