<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Repositories
use App\Repositories\{
    CategoryRepository,
    SupplierRepository,
    ProductRepository,
    StockTransactionRepository,
    StockOpnameRepository,
    UserRepository
};

// Models
use App\Models\{
    Category,
    Supplier,
    Product,
    StockTransaction,
    StockOpname,
    User
};

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CategoryRepository::class, fn() => new CategoryRepository(new Category));
        $this->app->bind(SupplierRepository::class, fn() => new SupplierRepository(new Supplier));
        $this->app->bind(ProductRepository::class, fn() => new ProductRepository(new Product));
        $this->app->bind(StockTransactionRepository::class, fn() => new StockTransactionRepository(new StockTransaction));
        $this->app->bind(StockOpnameRepository::class, fn() => new StockOpnameRepository(new StockOpname));
        $this->app->bind(UserRepository::class, fn() => new UserRepository(new User));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}