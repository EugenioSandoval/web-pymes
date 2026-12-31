<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginaVentaTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_de_venta_carga(): void
    {
        $this->get('/')->assertOk()->assertSee('Planes')->assertSee('Estamos en '.now()->year);
    }

    public function test_el_formulario_guarda_el_contacto(): void
    {
        $this->post('/contacto', ['nombre' => 'Ana', 'telefono' => '+56911112222', 'paquete' => 'Web informativa'])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', ['nombre' => 'Ana', 'paquete' => 'Web informativa']);
    }

    public function test_el_formulario_exige_nombre_y_telefono(): void
    {
        $this->post('/contacto', [])->assertSessionHasErrors(['nombre', 'telefono']);
        $this->assertSame(0, Lead::count());
    }

    public function test_solo_el_admin_entra_al_panel_de_contactos(): void
    {
        $demo = User::factory()->create(['rol' => 'clinica']);
        $admin = User::factory()->create(['rol' => 'admin']);

        $this->actingAs($demo)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_el_enlace_de_un_rubro_muestra_la_pagina_adaptada(): void
    {
        $this->get('/?rubro=veterinarias')->assertOk()
            ->assertSee('Software para '.config('rubros.veterinarias.palabra'))
            ->assertSee('data-activo="veterinarias"', false);
    }

    public function test_un_rubro_inventado_muestra_la_pagina_general(): void
    {
        $this->get('/?rubro=nada')->assertOk()->assertSee('data-elegido=""', false);
        $this->get('/?rubro[]=x')->assertOk();
    }

    public function test_todos_los_rubros_se_ven_y_tienen_sus_datos(): void
    {
        foreach (config('rubros') as $slug => $rubro) {
            $this->get('/?rubro='.$slug)->assertOk()->assertSee($rubro['gancho']);
            $this->assertCount(3, $rubro['funciones'], $slug);
            $this->assertCount(3, $rubro['antes'], $slug);
            $this->assertCount(3, $rubro['ahora'], $slug);
        }
    }

    public function test_el_visitante_puede_marcar_lo_que_necesita(): void
    {
        $respuesta = $this->get('/')->assertOk()->assertSee('Tú dices qué necesitas');

        foreach (config('negocio.modulos') as $modulo) {
            $respuesta->assertSee('data-modulo="'.$modulo['titulo'].'"', false);
        }
    }
}
