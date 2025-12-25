<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // the fillable variable, like says which columns for a object can be mass - changed through mass assignment (update, create)
    protected $table = 'task'; // since normally the table inside the database is always called for plural of the model so that would be tasks, but since i called it "task" i gotta make sure php knows what table i am talking about, so i am creating a variable called task = to the name of the table
    protected $fillable = [
        'name',
        'description',
        'date',
        'time'
    ];
}
