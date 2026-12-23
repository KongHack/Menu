<?php

declare(strict_types=1);

namespace GCWorld\Menu\Tests;

use GCWorld\Menu\Menu;
use PHPUnit\Framework\TestCase;

final class Bootstrap5Test extends TestCase
{
    protected function tearDown(): void
    {
        Menu::setMenuMode(Menu::MENU_MODE_BOOTSTRAP_3);
    }

    public function testSwitchingModeRendersTheEntireMenuInTheSelectedTheme(): void
    {
        $menu = (new Menu())->setNavbarBrandOverlay('<strong>Test</strong>');
        $menu->googleSearchURL = '/search';
        $menu->addDropDownNotice('alerts', 'Alerts', true)->addItem('!', 'Read me', '/alerts');
        $menu->addLink('home', 'Home', '/', true);
        $menu->addDropDown('tools', 'Tools', true)->addPanel('tools', 'Tools')
            ->addBlock('quick', 'Quick')->addLink('quick')->setClass('default')->setName('Quick');
        $menu->addDropDownHTML('custom', 'Custom')->setHTML('<em>Custom</em>');
        $wide = $menu->addDropDownWide('account', 'Account')->setDefault('first');
        $wide->addPanel('first', 'First')->addBlock('more', 'More')->addLink('next')->setLoader('second');
        $wide->addPanel('second', 'Second')->addBlock('details', 'Details')->setHTML('Details here');

        $legacy = $menu->returnMenu();
        self::assertStringContainsString('navbar-default', $legacy);
        Menu::setMenuMode(Menu::MENU_MODE_BOOTSTRAP_5);
        $html = $menu->returnMenu();
        self::assertSame(4, substr_count($html, 'data-bs-toggle="dropdown"'));
        foreach ([
            'data-bs-toggle="collapse"', 'gc-navbar-brand-overlay', 'action="/search"',
            'nav-link no-ajaxy', 'navbar-nav ms-auto', 'dropdown-menu p-3 dropdown-menu-end',
            'notification-dropdown-menu dropdown-menu-end', 'dropdown-item notification-entry',
            'Read me', 'btn-secondary w-100', '<em>Custom</em>', 'position-static',
            'w-100 start-0', 'card-header', 'aria-controls="MENU_second"',
            'id="MENU_second" style="display:none"', 'Details here',
        ] as $expected) {
            self::assertStringContainsString($expected, $html);
        }
        foreach (['data-toggle=', 'yamm', 'btn-block', 'navbar-right', 'panel-heading', '$('] as $obsolete) {
            self::assertStringNotContainsString($obsolete, $html);
        }
        Menu::setMenuMode(Menu::MENU_MODE_BOOTSTRAP_3);
        self::assertSame($legacy, $menu->returnMenu());
    }

    public function testUnknownThemeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Menu::setMenuMode('unknown');
    }
}
