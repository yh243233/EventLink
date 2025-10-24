<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use SellingPartnerApi\Seller\SellerConnector;
use App\Services\SpApi\EasyShip\EasyShipServiceInterface;
use App\Services\SpApi\EasyShip\EasyShipService;
use App\Services\SpApi\EasyShip20220323Service;
use App\Services\SpApi\EasyShipNewVersionService;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // SellerConnectorクラスの使えるメソッド一覧を取得
        $methods = get_class_methods(SellerConnector::class);

        // EasyShipAPIのバージョンを取得
        $versions = [];
        foreach ($methods as $m) {
            if (preg_match('/^easyShipV(\d{8})$/', $m, $match)) {
                $versions[] = $match[1];
            }
        }

        // 最新のバージョンを選定
        rsort($versions);

        // バージョンごとにインターフェースの実装をバインド
        if ($versions[0] === '20220323') {
            $this->app->bind(EasyShipServiceInterface::class, EasyShipService::class);
            //$this->app->bind(EasyShipServiceInterface::class, EasyShip20220323Service::class);
        } else {
            //$this->app->bind(EasyShipServiceInterface::class, EasyShipNewVersionService::class);
        }

        //// EasyShipServiceをDIで利用できるようにバインド
        //$this->app->singleton(EasyShipService::class, function ($app) {
        //    $easyShipApi = $app->make(EasyShipServiceInterface::class);
        //    return new EasyShipService($easyShipApi);
        //});
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        // routes/api.php のルート定義を 'api' プレフィックス＆APIミドルウェアで読み込む
        Route::prefix('api')->middleware('api')->group(base_path('routes/api.php'));
    }
}
