<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class BookDuskTest extends DuskTestCase
{
    /**
     * Un utilisateur peut ajouter un livre via l'interface graphique.
     */
    public function testUserCanAddBook(): void
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/book/create')
                    ->type('designation', 'Livre de Test Dusk')
                    ->type('auteur', 'Auteur Dusk')
                    ->type('prix', '19.99')
                    ->type('type', 'Dusk Type')
                    ->type('description', 'Ceci est un livre créé via Dusk')
                    ->attach('cover', public_path('covers/no_cover.jpg'))
                    ->press('Ajouter') // Ou le nom/sélecteur de votre bouton
                    ->assertPathIs('/book')
                    ->assertSee('Livre de Test Dusk');
        });
    }
}
