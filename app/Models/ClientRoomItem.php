<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientRoomItem extends Model
{
    protected $table = 'client_room_items';

    protected $fillable = ['client', 'item', 'visible', 'updated_on'];

    protected $casts = ['visible' => 'boolean', 'updated_on' => 'date'];
}
