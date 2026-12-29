<?php

namespace App\View\Components\Partials\Admin;

use Illuminate\View\Component;
use Illuminate\View\View;

class Breadcrumb extends Component
{
    public $breadcrumbs;
    public $kandang = "Kandang";
    public $kandang_ayam = "Kandang Ayam";
    public $zona = "Zona Kandang";
    public $ayam = "Data Ayam";
    public $kelompok = "Kelompok";
    public $kelompok_ayam = "Kelompok Ayam";
    public $pakan_obat = "Pakan dan Obat";
    public $pakan = "Pakan";
    public $obat = "Obat";
    public $vitamin = "Vitamin";

    public function __construct()
    {
        $menus = [
            //dashboard
            'admin.dashboard.*' => [
                ['title' => 'Dashboard', 'url' => null],
            ],

            //houses

            'admin.houses.index' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->kandang_ayam, 'url' => null],          // halaman aktif, tanpa link
            ],

            'admin.houses.create' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->kandang_ayam, 'url' => route('admin.houses.index')],
                ['title' => 'Tambah Kandang', 'url' => null],
            ],

            'admin.houses.edit' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->kandang_ayam, 'url' => route('admin.houses.index')],
                ['title' => 'Ubah Kandang', 'url' => null],
            ],

            //zones

            'admin.zones.index' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->zona, 'url' => null],
            ],

            'admin.zones.create' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->zona, 'url' => route('admin.zones.index')],
                ['title' => 'Tambah Zona', 'url' => null],
            ],

            'admin.zones.show' => [
                ['title' => $this->kandang, 'url' => null],
                ['title' => $this->zona, 'url' => route('admin.zones.index')],
                ['title' => 'Detail Zona Kandang', 'url' => null],
            ],
            'admin.houses.zones.contiguous' => [
                ['title' => $this->kandang, 'url' => route('admin.houses.index')],
                ['title' => $this->zona, 'url' => route('admin.zones.index')],
                ['title' => 'Tambah Kamar Berurutan', 'url' => null],
            ],

            //chickens
            'admin.chickens.index' => [
                ['title' => $this->kelompok, 'url' => null],
                ['title' => $this->ayam, 'url' => null],
            ],

            'admin.chickens.create' => [
                ['title' => $this->kelompok, 'url' => null],
                ['title' => $this->ayam, 'url' => route('admin.chickens.index')],
                ['title' => 'Daftarkan Ayam', 'url' => null],
            ],

            'admin.chickens.edit' => [
                ['title' => $this->kelompok, 'url' => null],
                ['title' => $this->ayam, 'url' => route('admin.chickens.index')],
                ['title' => 'Ubah Daftar Ayam', 'url' => null],
            ],

            //flocks
            'admin.flocks.index' => [
                ['title' => $this->kelompok, 'url' => null],
                ['title' => $this->kelompok_ayam, 'url' => null],
            ],

            'admin.flocks.create' => [
                ['title' => $this->kelompok, 'url' => null],
                ['title' => $this->kelompok_ayam, 'url' => route('admin.flocks.index')],
                ['title' => 'Tambah kelompok Ayam', 'url' => null],
            ],
            

            //health
            'admin.health.*' => [
                ['title' => 'Kesehatan', 'url' => null],
            ],

            //feed and medicine
            'admin.feed.index' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->pakan, 'url' => null],
            ],

            'admin.feed.create' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->pakan, 'url' => route('admin.feed.index')],
                ['title' => 'Tambah pakan', 'url' => null],
            ],

            'admin.feed.edit' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->pakan, 'url' => route('admin.feed.index')],
                ['title' => 'Edit pakan', 'url' => null],
            ],

            'admin.feed.show' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->pakan, 'url' => route('admin.feed.index')],
                ['title' => 'Detail pakan', 'url' => null],
            ],

            // 
            'admin.medicine.index' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->obat, 'url' => null],
            ],

            'admin.medicine.create' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->obat, 'url' => route('admin.medicine.index')],
                ['title' => 'Tambah obat', 'url' => null],
            ],

            'admin.medicine.edit' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->obat, 'url' => route('admin.medicine.index')],
                ['title' => 'Edit obat', 'url' => null],
            ],

            'admin.medicine.show' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->obat, 'url' => route('admin.medicine.index')],
                ['title' => 'Detail obat', 'url' => null],
            ],

            'admin.vitamin.*' => [
                ['title' => $this->pakan_obat, 'url' => null],
                ['title' => $this->vitamin, 'url' => null],
            ],

            // IOT Controll
            // 1. Lamp
            'admin.lamp.index' => [
                ['title' => 'Kontrol IOT', 'url' => null],
                ['title' => 'Lampu', 'url' => null],
            ],
        ];

        $this->breadcrumbs = [];

        foreach ($menus as $route => $items) {
            if (request()->routeIs($route)) {
                $this->breadcrumbs = $items;
                break;
            }
        }
    }

    public function render(): View
    {
        return view('components.partials.admin.breadcrumb');
    }
}