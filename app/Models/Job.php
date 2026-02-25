php <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    //
    protected $table="jobus";

    protected $fillable =[
        'title',
        'salary',
        'location',
        'description',
    ];
}
