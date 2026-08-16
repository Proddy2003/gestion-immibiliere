<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'subject_label'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log(string $action, string $subjectLabel): void
    {
        static::create([
            'user_id'       => auth()->id(),
            'action'        => $action,
            'subject_label' => $subjectLabel,
        ]);
    }
}
