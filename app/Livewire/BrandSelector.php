<?php

namespace App\Livewire;

use App\Helpers\DateHelpers;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\KarshenasiRequest;
use App\Models\Neighborhood;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Morilog\Jalali\Jalalian;


class BrandSelector extends Component
{
    public $brands = [];
    public $brand = '';
    public $model = '';
    public $models = [];
    public $price = null;

    public $name = '';
    public $phone = '';
    public $neighborhood = '';
    public $city = '';
    public $address = '';
    public $step = 1;
    public $neighborhoodSearch = '';
    public $neighborhoods = [];
    public $delivery_date = '';
    public $time = '';
    public $description = '';
    public $showNeighborhoods = false;


    public function __construct()
    {
        Neighborhood::all()->map(function (Neighborhood $neighborhood) {
            $this->neighborhoods[$neighborhood->id] = $neighborhood->name;
        });
        $this->delivery_date = Jalalian::now()->format('Y/m/d');

    }

    public $cities = [];

    protected $listeners = ['setDate'];

    public function setDate($payload)
    {
        $this->delivery_date = $payload['date'];
    }

    public function setTime($payload)
    {
        $this->time = $payload['time'];
    }

    public function setDescription($payload){
        $this->description = $payload['description'];
}


    public function mount()
    {
        $this->delivery_date = Jalalian::now()->format('Y/m/d');
    }



    public function updatedBrand(int $value)
    {
        $this->model = '';
        $this->price = null;
        $this->brands = [];
        $this->models = [];
//        $this->brand = Brand::find($value)->name;
          Cache::remember("model_$value", 3600, function() use ($value) {
              BrandModel::query()->where('brand_id', $value)->get()->map(function (BrandModel $model) {
                  $this->models[] = ['id' => $model->id, 'name' => $model->name];
              });
          });
    }

    public function updatedModel(int $value)
    {
        $this->price = Cache::remember("karshenasi_price_$value", 3600, function () use ($value) {
            return BrandModel::query()->find($value)->karshenasi_price;
        });
        $this->dispatch('priceUpdated', $this->price);
    }

    public function updatedProvince($value)
    {
        $this->city = '';

        if ($value === 'tehran') {
            $this->cities = [
                'tehran_city' => 'تهران',
                'karaj' => 'کرج',
            ];
        } elseif ($value === 'isfahan') {
            $this->cities = [
                'isfahan_city' => 'اصفهان',
                'kashan' => 'کاشان',
            ];
        } elseif ($value === 'fars') {
            $this->cities = [
                'shiraz' => 'شیراز',
                'marvdasht' => 'مرودشت',
            ];
        } else {
            $this->cities = [];
        }
    }

    public function submitOrder()
    {
        $this->validate([
            'name' => 'required|min:3',
            'phone' => 'required|min:10',
            'neighborhood' => 'required',
            'address' => 'required|min:10',
            'delivery_date' => 'required',
            'time' => 'required',
            'model' => 'required',
            'brand' => 'required',
        ]);

        $date = explode('/', $this->delivery_date);
        $gregorianDate = implode('-' ,DateHelpers::jalaliToGregorian($date[0], $date[1], $date[2])) ;
        KarshenasiRequest::create([
            'name' => $this->name,
            'phone_number' => $this->phone,
            'date' => $gregorianDate,
            'time' => $this->time,
            'neighborhood_id' => $this->neighborhood,
            'address' => $this->address,
            'brand_id' => $this->brand,
            'brand_model_id' => $this->model,
            'delivery_date' => $this->description
        ]);

        $this->step = 1;
        session()->flash('success', 'سفارش شما با موفقیت ثبت شد ✨');


        $this->reset([
            'name',
            'phone',
            'neighborhood',
            'address',
            'delivery_date',
            'time',
            'brand',
            'model',
            'description',
            'price'
        ]);
    }

    public function updatedNeighborhoodSearch()
    {
        $this->showNeighborhoods = true;
    }

    public function selectNeighborhood($id)
    {
        $selected = Neighborhood::findOrFail($id);

        $this->neighborhood = $selected->name;
        $this->neighborhoodSearch = $selected->name;

        $this->showNeighborhoods = false;
    }

    public function clearNeighborhood()
    {
        $this->neighborhood = '';
        $this->neighborhoodSearch = '';
        $this->showNeighborhoods = true;
    }

    public function goToUserForm()
    {
        $this->step = 2;
        $this->dispatch('step2Loaded', 1);
    }

    public function goBack()
    {
        $this->step = 1;
    }

    public function getFilteredNeighborhoodsProperty()
    {
        if (!$this->neighborhoodSearch) {
            return $this->neighborhoods;
        }

        return collect($this->neighborhoods)
            ->filter(fn($label) => mb_stripos($label, $this->neighborhoodSearch) !== false)
            ->toArray();
    }

    public function render()
    {
        $this->brands = [];
        Cache::remember('brands', 3600, function () {
             Brand::all()->map(function ($brand) {
                $this->brands[] = ['id' => $brand->id, 'name' => $brand->name];
            });
        });

        $this->neighborhoods = Neighborhood::query()
            ->where('n_city_id', 329)
            ->when($this->neighborhoodSearch, function ($query) {
                $query->where('name', 'like', '%' . $this->neighborhoodSearch . '%');
            })
            ->orderBy('name')
            ->limit(15)
            ->get();

        return view('livewire.brand-selector', ['brands' => $this->brands,  'neighborhoods' => $this->neighborhoods,])
            ->layout('layouts.karshenasi-layout');
    }
}
