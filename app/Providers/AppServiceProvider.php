<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{

 public function boot(): void 
 {
   if(Schema::hasTable('categories')){
      View::share('categories', Category::orderBy('name')->get());
    };

   Fortify::loginView(function() {
    return view('auth.login');
   });

   Fortify::registerView(function (){
     return view('auth.register');
   });
 }
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   
}
