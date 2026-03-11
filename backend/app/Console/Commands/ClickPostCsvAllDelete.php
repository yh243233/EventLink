<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ClickPostCsvAllDelete extends Command
{
    /**
     * コマンドのシグニチャ（artisan コマンドとして呼び出される名前）
     *
     * @var string
     */
    protected $signature = 'app:click-post-csv-all-delete';

    /**
     * コマンドの説明
     *
     * @var string
     */
    protected $description = 'storage/app/public/csvs ディレクトリ配下の全ファイルを削除します。';

    /**
     * コマンド実行時に呼ばれるメソッド
     * 
     * @return int
     */
    public function handle()
    {
        // storage/app/public/csvs ディレクトリへのパスを作成
        $csvDirectory = storage_path('app/public/csvs');

        // ディレクトリの存在確認
        if (! File::exists($csvDirectory)) {
            $this->info("ディレクトリが存在しません: {$csvDirectory}");
            return 0;
        }

        // ディレクトリ内のファイル一覧を取得してすべて削除
        $files = File::files($csvDirectory);

        // 削除するファイルがない場合
        if (empty($files)) {
            $this->info("削除するファイルはありませんでした。");
            return 0;
        }

        // ファイル削除を実行
        foreach ($files as $file) {
            File::delete($file->getPathname());
        }

        $this->info("storage/app/public/csvs 以下のファイルをすべて削除しました。");
        return 0;
    }
}
