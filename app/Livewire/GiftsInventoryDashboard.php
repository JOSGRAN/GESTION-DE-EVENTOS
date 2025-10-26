<?php

namespace App\Livewire;

use App\Models\Gift;
use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Facades\Schema;

class GiftsInventoryDashboard extends Component
{
    public int $pendientes = 0;
    public int $recibidos = 0;
    public array $categorias = [];

    public ?int $categoriaId = null;
    public ?string $estado = null; // 'Pendiente' | 'Recibido' | null
    public string $sortBy = 'prioridad'; // 'prioridad' | 'categoria' | 'id'
    public string $sortDir = 'asc'; // 'asc' | 'desc'

    protected $queryString = [
        'categoriaId' => ['except' => null],
        'estado' => ['except' => null],
        'sortBy' => ['except' => 'prioridad'],
        'sortDir' => ['except' => 'asc'],
    ];

    public function mount()
    {
        $this->pendientes = Gift::where('estado', 'Pendiente')->count();
        $this->recibidos = Gift::where('estado', 'Recibido')->count();
        $this->categorias = Category::orderBy('prioridad')
            ->get()
            ->map(function ($cat) {
                $pend = $cat->gifts()->where('estado','Pendiente')->count();
                $rec = $cat->gifts()->where('estado','Recibido')->count();
                $total = $pend + $rec;
                return [
                    'id' => $cat->id,
                    'nombre' => $cat->nombre,
                    'nombre_normalizado' => $cat->nombre_normalizado,
                    'prioridad' => $cat->prioridad,
                    'pendientes' => $pend,
                    'recibidos' => $rec,
                    'total' => $total,
                ];
            })->toArray();

        // Restaurar ordenamiento desde preferencias de usuario si la columna existe
        if (auth()->check() && Schema::hasColumn('users', 'preferences')) {
            $prefs = auth()->user()->preferences ?? [];
            $sb = data_get($prefs, 'giftsSort.sortBy');
            $sd = data_get($prefs, 'giftsSort.sortDir');
            if ($sb) $this->sortBy = $sb;
            if ($sd) $this->sortDir = $sd;
        }

        // Restaurar filtros (estado y categoriaId) desde preferencias de usuario si existen
        if (auth()->check() && Schema::hasColumn('users', 'preferences')) {
            $prefs = auth()->user()->preferences ?? [];
            $estadoPref = data_get($prefs, 'giftsFilter.estado');
            $categoriaPref = data_get($prefs, 'giftsFilter.categoriaId');
            if ($estadoPref !== null && $estadoPref !== '') {
                $this->estado = $estadoPref;
            }
            if ($categoriaPref !== null && $categoriaPref !== '') {
                $this->categoriaId = (int) $categoriaPref;
            }
        }
    }

    public function updatedSortBy()
    {
        $this->saveSortPreference();
    }

    public function updatedSortDir()
    {
        $this->saveSortPreference();
    }

    public function updatedEstado()
    {
        $this->saveFilterPreference('estado', $this->estado);
    }

    public function updatedCategoriaId()
    {
        $this->saveFilterPreference('categoriaId', $this->categoriaId);
    }

    protected function saveSortPreference(): void
    {
        if (auth()->check() && Schema::hasColumn('users', 'preferences')) {
            $user = auth()->user();
            $prefs = $user->preferences ?? [];
            data_set($prefs, 'giftsSort.sortBy', $this->sortBy);
            data_set($prefs, 'giftsSort.sortDir', $this->sortDir);
            $user->preferences = $prefs;
            $user->save();
        }
    }

    protected function saveFilterPreference(string $key, $value): void
    {
        if (auth()->check() && Schema::hasColumn('users', 'preferences')) {
            $user = auth()->user();
            $prefs = $user->preferences ?? [];
            if ($key === 'categoriaId') {
                data_set($prefs, 'giftsFilter.categoriaId', $value);
            } elseif ($key === 'estado') {
                data_set($prefs, 'giftsFilter.estado', $value);
            }
            $user->preferences = $prefs;
            $user->save();
        }
    }

    public function render()
    {
        $categories = Category::orderBy('prioridad')->get();
        $giftsQuery = Gift::query()->with('category');

        if ($this->categoriaId) {
            $giftsQuery->where('categoria_id', $this->categoriaId);
        }
        if ($this->estado) {
            $giftsQuery->where('estado', $this->estado);
        }

        if ($this->sortBy === 'prioridad') {
            $giftsQuery->leftJoin('categories', 'gifts.categoria_id', '=', 'categories.id')
                ->select('gifts.*')
                ->orderBy('categories.prioridad', $this->sortDir);
        } elseif ($this->sortBy === 'categoria') {
            $giftsQuery->leftJoin('categories', 'gifts.categoria_id', '=', 'categories.id')
                ->select('gifts.*')
                ->orderBy('categories.nombre', $this->sortDir);
        } else {
            $giftsQuery->orderBy('id', $this->sortDir);
        }

        $gifts = $giftsQuery->get();

        return view('livewire.gifts-inventory-dashboard', [
            'categories' => $categories,
            'gifts' => $gifts,
        ]);
    }
}
