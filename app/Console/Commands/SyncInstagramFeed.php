<?php

namespace App\Console\Commands;

use App\Services\InstagramFeedService;
use Illuminate\Console\Command;

class SyncInstagramFeed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'instagram:sync {--refresh-token : Renueva el token de larga duración de Meta antes de sincronizar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincroniza el feed de Instagram de la Home y renueva opcionalmente el token oficial de Meta';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('refresh-token') && InstagramFeedService::configuredAccessToken() !== '') {
            $refreshResult = InstagramFeedService::refreshLongLivedToken();
            if ($refreshResult['ok']) {
                $this->info($refreshResult['message']);
            } else {
                $this->warn($refreshResult['message']);
            }
        }

        $result = InstagramFeedService::forceSync();

        if ($result['ok']) {
            $this->info($result['message']);
        } else {
            $this->warn($result['message']);
        }

        if (! $result['ok'] && $result['count'] === 0) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
