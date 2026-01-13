<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class DockerStack extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'docker_stacks';

    protected $fillable = [
        'label',
        'value',
        'image',
        'tags',
        'env_keys',
        'default_port'
    ];

    protected $casts = [
        'tags' => 'array',
        'env_keys' => 'array',
    ];
}
