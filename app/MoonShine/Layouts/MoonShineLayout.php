<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\CompactLayout;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Laravel\Components\Layout\{Locales, Notifications, Profile, Search};
use MoonShine\UI\Components\{Breadcrumbs,
    Components,
    Layout\Flash,
    Layout\Div,
    Layout\Body,
    Layout\Burger,
    Layout\Content,
    Layout\Footer,
    Layout\Head,
    Layout\Favicon,
    Layout\Assets,
    Layout\Meta,
    Layout\Header,
    Layout\Html,
    Layout\Layout,
    Layout\Logo,
    Layout\Menu,
    Layout\Sidebar,
    Layout\ThemeSwitcher,
    Layout\TopBar,
    Layout\Wrapper,
    When};

final class MoonShineLayout extends CompactLayout
{
    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            ...parent::menu(),
        ];
    }

    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        // No llamamos a parent::colors para reemplazar completamente la configuración de colores
        // parent::colors($colorManager);

        // Configuración de colores oficiales de Dracula Theme
        // Paleta: https://draculatheme.com/contribute#color-palette
        
        // Convertimos los colores hexadecimales a RGB
        // Background: #282A36 -> 40, 42, 54
        // Current Line: #44475A -> 68, 71, 90
        // Selection: #44475A -> 68, 71, 90
        // Foreground: #F8F8F2 -> 248, 248, 242
        // Comment: #6272A4 -> 98, 114, 164
        // Red: #FF5555 -> 255, 85, 85
        // Orange: #FFB86C -> 255, 184, 108
        // Yellow: #F1FA8C -> 241, 250, 140
        // Green: #50FA7B -> 80, 250, 123
        // Cyan: #8BE9FD -> 139, 233, 253
        // Purple: #BD93F9 -> 189, 147, 249
        // Pink: #FF79C6 -> 255, 121, 198
        
        $colorManager
            // Colores principales
            ->set('primary', '189, 147, 249')          // Purple
            ->set('secondary', '255, 121, 198')        // Pink
            ->set('body', '40, 42, 54')                // Background
            
            // Colores de estado
            ->set('success-bg', '80, 250, 123')        // Green
            ->set('success-text', '40, 42, 54')        // Background (contraste)
            ->set('warning-bg', '255, 184, 108')       // Orange
            ->set('warning-text', '40, 42, 54')        // Background (contraste)
            ->set('error-bg', '255, 85, 85')           // Red
            ->set('error-text', '248, 248, 242')       // Foreground
            ->set('info-bg', '139, 233, 253')          // Cyan
            ->set('info-text', '40, 42, 54')           // Background (contraste)
            
            // Tonos oscuros para diferentes elementos
            ->bulkAssign([
                'dark' => [
                    'DEFAULT' => '40, 42, 54',          // Background
                    '50' => '98, 114, 164',            // Comment
                    '100' => '68, 71, 90',             // Current Line
                    '200' => '68, 71, 90',             // Selection
                    '300' => '68, 71, 90',             // Bordes
                    '400' => '68, 71, 90',             // Dropdowns, botones
                    '500' => '68, 71, 90',             // Fondo de botón
                    '600' => '40, 42, 54',             // Filas de tabla
                    '700' => '40, 42, 54',             // Fondo de contenido
                    '800' => '40, 42, 54',             // Fondo de sidebar
                    '900' => '40, 42, 54',             // Fondo principal
                ]
            ])
            
            // Configuración de elementos específicos
            ->background('40, 42, 54')                 // Background
            ->content('40, 42, 54')                    // Background
            ->borders('68, 71, 90')                    // Selection
            ->tableRow('68, 71, 90');                  // Current Line
    }

    public function build(): Layout
    {
        return parent::build();
    }
}
