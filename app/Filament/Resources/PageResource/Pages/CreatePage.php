<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Tenant;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = app(Tenant::class);
        
        if ($tenant) {
            $data['tenant_id'] = $tenant->id;
        } elseif (Auth::user()->hasRole('super_admin') && !isset($data['tenant_id'])) {
            // Super admin must specify tenant when creating outside tenant context
            throw new \Exception('Tenant ID is required');
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}