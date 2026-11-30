<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Adicione esta linha para importar o modelo User

class Contact extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'type', 'notes', 'photo', 'user_id'];
    // Adicione 'user_id' à lista de atributos preenchíveis

    public function user() // Associação com o modelo User
    {
        return $this->belongsTo(User::class);
    }
}
