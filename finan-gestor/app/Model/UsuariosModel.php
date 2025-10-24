<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class UsuariosModel extends Model
{
    protected $table = 'usuarios';
    protected $fillable = ['nome', 'email', 'login', 'data_nascimento', 'senha'];
}
