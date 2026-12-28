<?php

namespace App\Models\Programacion;

use Illuminate\Database\Eloquent\Model;

/**
 * @property integer $id
 * @property integer $programacion_id
 * @property string $fotografia
 * @property string $nombre_foto
 * @property string $created_at
 * @property string $updated_at
 * @property integer $iduserCreated
 * @property integer $iduserUpdated
 * @property Programacion $programacion
 * @property User $user
 * @property User $user
 */
class RolloFoto extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'programacion_rollo_foto';

    /**
     * @var array
     */
    protected $fillable = ['programacion_id', 'fotografia', 'nombre_foto', 'created_at', 'updated_at', 'iduserCreated', 'iduserUpdated'];

    public function programacion()
    {
        return $this->hasMany('App\Models\Programacion\Programacion');
    }

    public function userCreated()
    {
        return $this->belongsTo('App\Models\User', 'iduserCreated');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo('App\Models\User', 'iduserUpdated');
    }
}
