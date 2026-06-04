<?php

use App\Http\Requests\StoreBookRequest;
use Illuminate\Support\Facades\Validator;

test('la validation réussit avec des données correctes', function () {
    $request = new StoreBookRequest();

    $rules = $request->rules();
    $data = [
        'designation' => 'Nouveau Livre unique',
        'auteur' => 'Auteur de test',
        'prix' => 19.99,
        'type' => 'Roman',
        'description' => 'Ma super description',
        'cover' => \Illuminate\Http\UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg')
    ];

    $validator = Validator::make($data, $rules);

    expect($validator->passes())->toBeTrue();
});

test('la validation échoue si des champs requis manquent', function () {
    $request = new StoreBookRequest();

    $rules = $request->rules();
    $data = [];

    $validator = Validator::make($data, $rules);

    expect($validator->passes())->toBeFalse();
    expect($validator->errors()->keys())->toContain('designation', 'auteur', 'prix', 'type', 'cover');
});
