<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['abreviatura', 'nombre','descripcion','tiempo_estimado','precio','orden_visual','recomendaciones','requiere_cita'];


     protected $hidden = [
    ];

     protected $casts = [
        
    ];

    // LISTAS BLANCAS PARA API
    protected $allowIncluded = ['Category','Status','Business','Appointment'];
    protected $allowFilter = ['id','abreviatura', 'nombre','descripcion','tiempo_estimado','precio','orden_visual','recomendaciones','requiere_cita','status_id','category_id','business_id'];
    protected $allowSort = ['id','abreviatura', 'nombre','descripcion','tiempo_estimado','precio','orden_visual','recomendaciones','requiere_cita'];



    public function Category () {
        return $this->belongsTo(Category::class);
    }
    public function Status () {
        return $this->belongsTo(Status::class);
    }
    public function Business () {
        return $this->belongsTo(Business::class);
    }
    public function Appointment () {
        return $this->belongsTo(Appointment ::class);
    }
public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }
        
        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);
        
        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }
        
        $query->with($relations);
    }
    
    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }
        
        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);
        
        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }
    
    public function scopeSort(Builder $query)
    {
        if (empty($this->allowSort) || empty(request('sort'))) {
            return;
        }
        
        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);
        
        foreach ($sortFields as $sortField) {
            $direction = 'asc';
            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }
            
            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }
    
    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {
            $perPage = intval(request('perPage'));
            if ($perPage) {
                return $query->paginate($perPage);
            }
        }
        return $query->get();
    }
}
