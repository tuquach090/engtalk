<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class MenuItem extends Model
{
    protected $fillable = ['menu_id', 'name', 'type', 'route_name', 'params', 'order', 'target'];

    protected $casts = [
        'params' => 'array',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function getLinkAttribute()
    {
        if ($this->type === 'custom') {
            return $this->url ?? '#';
        }

        if ($this->type === 'system') {
            if (Route::has($this->route)) {
                return route($this->route, $this->params ?? []);
            }

            return '#route-not-found';
        }

        return '#';
    }


    public function getIsActiveAttribute()
    {
        if ($this->type === 'custom') {
            return request()->fullUrl() === $this->url;
        }

        if ($this->type === 'system') {
            return request()->routeIs($this->route);
        }

        return false;
    }
}
