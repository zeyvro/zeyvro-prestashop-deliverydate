<?php
/**
 * Module: zeyvro_deliverydate v2.0.2
 * Descripción: Muestra "Recíbelo el [día]" en ficha y listados de producto.
 * Compatible: PrestaShop 8.x
 * Author: Zeyvro
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class Zeyvro_Deliverydate extends Module
{
    public function __construct()
    {
        $this->name          = 'zeyvro_deliverydate';
        $this->tab           = 'front_office_features';
        $this->version       = '2.0.2';
        $this->author        = 'Zeyvro';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => _PS_VERSION_,
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Zeyvro Delivery Date');
        $this->description = $this->l('Shows the estimated delivery date on product pages and listings. Fully customizable.');

        // §7.1 — Auto-upgrade al subir ZIP por BO
        if (defined('_PS_ADMIN_DIR_') && !defined('ZEYVRODELIVERYDATE_UPGRADING')) {
            $this->runAutoUpgrade();
        }
    }

    /* -----------------------------------------------------------------------
     * INSTALACIÓN / DESINSTALACIÓN
     * --------------------------------------------------------------------- */

    public function install()
    {
        $ok = parent::install()
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('displayProductButtons')
            && $this->registerHook('displayProductPriceBlock')
            && $this->registerHook('header')
            && $this->installConfig();
        if ($ok) {
            $this->clearAllCaches();
        }
        return $ok;
    }

    public function uninstall()
    {
        return parent::uninstall() && $this->uninstallConfig();
    }

    private function installConfig()
    {
        Configuration::updateValue('DD_CUTOFF_HOUR',     16);
        Configuration::updateValue('DD_HOLIDAYS',        '');
        Configuration::updateValue('DD_LABEL_FAST',      'Recíbelo el');
        Configuration::updateValue('DD_LABEL_SLOW',      'Recíbelo entre el');
        Configuration::updateValue('DD_LABEL_OUT',       'Agotado - Consultar disponibilidad');
        Configuration::updateValue('DD_ICON_FAST',       '🚚');
        Configuration::updateValue('DD_ICON_SLOW',       '📦');
        Configuration::updateValue('DD_ICON_OUT',        '⊘');
        Configuration::updateValue('DD_DAYS_FAST_MIN',   1);
        Configuration::updateValue('DD_DAYS_FAST_MAX',   2);
        Configuration::updateValue('DD_DAYS_SLOW_MIN',   3);
        Configuration::updateValue('DD_DAYS_SLOW_MAX',   5);
        Configuration::updateValue('DD_SHOW_PRODUCT',    1);
        Configuration::updateValue('DD_SHOW_LISTING',    1);
        Configuration::updateValue('DD_SHOW_SEARCH',     1);
        Configuration::updateValue('DD_FAST_BG',         '#edfaf0');
        Configuration::updateValue('DD_FAST_BORDER',     '#b2dfce');
        Configuration::updateValue('DD_FAST_COLOR',      '#1a6b3c');
        Configuration::updateValue('DD_FAST_BOLD',       1);
        Configuration::updateValue('DD_SLOW_BG',         '#fff8e1');
        Configuration::updateValue('DD_SLOW_BORDER',     '#ffe082');
        Configuration::updateValue('DD_SLOW_COLOR',      '#7a5100');
        Configuration::updateValue('DD_SLOW_BOLD',       0);
        Configuration::updateValue('DD_OUT_BG',          '#fdecea');
        Configuration::updateValue('DD_OUT_BORDER',      '#f5c6c2');
        Configuration::updateValue('DD_OUT_COLOR',       '#9b1c1c');
        Configuration::updateValue('DD_OUT_BOLD',        0);
        Configuration::updateValue('DD_FONT_SIZE',       '0.92');
        Configuration::updateValue('DD_BORDER_RADIUS',   6);
        Configuration::updateValue('DD_BORDER_WIDTH',    1);
        Configuration::updateValue('DD_PADDING_V',       10);
        Configuration::updateValue('DD_PADDING_H',       14);
        Configuration::updateValue('DD_SHOW_ICON',       1);
        Configuration::updateValue('DD_DATE_BOLD',       1);
        return true;
    }

    private function uninstallConfig()
    {
        $keys = [
            'DD_CUTOFF_HOUR','DD_HOLIDAYS',
            'DD_LABEL_FAST','DD_LABEL_SLOW','DD_LABEL_OUT',
            'DD_ICON_FAST','DD_ICON_SLOW','DD_ICON_OUT',
            'DD_DAYS_FAST_MIN','DD_DAYS_FAST_MAX',
            'DD_DAYS_SLOW_MIN','DD_DAYS_SLOW_MAX',
            'DD_SHOW_PRODUCT','DD_SHOW_LISTING','DD_SHOW_SEARCH',
            'DD_FAST_BG','DD_FAST_BORDER','DD_FAST_COLOR','DD_FAST_BOLD',
            'DD_SLOW_BG','DD_SLOW_BORDER','DD_SLOW_COLOR','DD_SLOW_BOLD',
            'DD_OUT_BG','DD_OUT_BORDER','DD_OUT_COLOR','DD_OUT_BOLD',
            'DD_FONT_SIZE','DD_BORDER_RADIUS','DD_BORDER_WIDTH',
            'DD_PADDING_V','DD_PADDING_H','DD_SHOW_ICON','DD_DATE_BOLD',
        ];
        foreach ($keys as $key) {
            Configuration::deleteByName($key);
        }
        return true;
    }

    /* -----------------------------------------------------------------------
     * CONFIGURACIÓN (Back-office)
     * --------------------------------------------------------------------- */

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submit_deliverydate')) {
            Configuration::updateValue('DD_CUTOFF_HOUR',     (int)   Tools::getValue('DD_CUTOFF_HOUR'));
            Configuration::updateValue('DD_HOLIDAYS',                 Tools::getValue('DD_HOLIDAYS'));
            Configuration::updateValue('DD_LABEL_FAST',              Tools::getValue('DD_LABEL_FAST'));
            Configuration::updateValue('DD_LABEL_SLOW',              Tools::getValue('DD_LABEL_SLOW'));
            Configuration::updateValue('DD_LABEL_OUT',               Tools::getValue('DD_LABEL_OUT'));
            Configuration::updateValue('DD_ICON_FAST',               Tools::getValue('DD_ICON_FAST'));
            Configuration::updateValue('DD_ICON_SLOW',               Tools::getValue('DD_ICON_SLOW'));
            Configuration::updateValue('DD_ICON_OUT',                Tools::getValue('DD_ICON_OUT'));
            Configuration::updateValue('DD_DAYS_FAST_MIN', (int)     Tools::getValue('DD_DAYS_FAST_MIN'));
            Configuration::updateValue('DD_DAYS_FAST_MAX', (int)     Tools::getValue('DD_DAYS_FAST_MAX'));
            Configuration::updateValue('DD_DAYS_SLOW_MIN', (int)     Tools::getValue('DD_DAYS_SLOW_MIN'));
            Configuration::updateValue('DD_DAYS_SLOW_MAX', (int)     Tools::getValue('DD_DAYS_SLOW_MAX'));
            Configuration::updateValue('DD_SHOW_PRODUCT',  Tools::getValue('DD_SHOW_PRODUCT')  ? 1 : 0);
            Configuration::updateValue('DD_SHOW_LISTING',  Tools::getValue('DD_SHOW_LISTING')  ? 1 : 0);
            Configuration::updateValue('DD_SHOW_SEARCH',   Tools::getValue('DD_SHOW_SEARCH')   ? 1 : 0);
            Configuration::updateValue('DD_FAST_BG',                 Tools::getValue('DD_FAST_BG'));
            Configuration::updateValue('DD_FAST_BORDER',             Tools::getValue('DD_FAST_BORDER'));
            Configuration::updateValue('DD_FAST_COLOR',              Tools::getValue('DD_FAST_COLOR'));
            Configuration::updateValue('DD_FAST_BOLD',    Tools::getValue('DD_FAST_BOLD')      ? 1 : 0);
            Configuration::updateValue('DD_SLOW_BG',                 Tools::getValue('DD_SLOW_BG'));
            Configuration::updateValue('DD_SLOW_BORDER',             Tools::getValue('DD_SLOW_BORDER'));
            Configuration::updateValue('DD_SLOW_COLOR',              Tools::getValue('DD_SLOW_COLOR'));
            Configuration::updateValue('DD_SLOW_BOLD',    Tools::getValue('DD_SLOW_BOLD')      ? 1 : 0);
            Configuration::updateValue('DD_OUT_BG',                  Tools::getValue('DD_OUT_BG'));
            Configuration::updateValue('DD_OUT_BORDER',              Tools::getValue('DD_OUT_BORDER'));
            Configuration::updateValue('DD_OUT_COLOR',               Tools::getValue('DD_OUT_COLOR'));
            Configuration::updateValue('DD_OUT_BOLD',     Tools::getValue('DD_OUT_BOLD')       ? 1 : 0);
            Configuration::updateValue('DD_FONT_SIZE',               Tools::getValue('DD_FONT_SIZE'));
            Configuration::updateValue('DD_BORDER_RADIUS', (int)     Tools::getValue('DD_BORDER_RADIUS'));
            Configuration::updateValue('DD_BORDER_WIDTH',  (int)     Tools::getValue('DD_BORDER_WIDTH'));
            Configuration::updateValue('DD_PADDING_V',     (int)     Tools::getValue('DD_PADDING_V'));
            Configuration::updateValue('DD_PADDING_H',     (int)     Tools::getValue('DD_PADDING_H'));
            Configuration::updateValue('DD_SHOW_ICON',    Tools::getValue('DD_SHOW_ICON')      ? 1 : 0);
            Configuration::updateValue('DD_DATE_BOLD',    Tools::getValue('DD_DATE_BOLD')      ? 1 : 0);

            $output .= $this->displayConfirmation($this->l('Configuración guardada correctamente.'));
        }

        $this->context->smarty->assign(array_merge(
            $this->getConfigValues(),
            [
                'module_dir'  => $this->_path,
                'form_action' => AdminController::$currentIndex . '&configure=' . $this->name . '&token=' . Tools::getAdminTokenLite('AdminModules'),
            ]
        ));

        return $output . $this->display(__FILE__, 'views/templates/admin/config.tpl');
    }

    private function getConfigValues(): array
    {
        $keys = [
            'DD_CUTOFF_HOUR','DD_HOLIDAYS',
            'DD_LABEL_FAST','DD_LABEL_SLOW','DD_LABEL_OUT',
            'DD_ICON_FAST','DD_ICON_SLOW','DD_ICON_OUT',
            'DD_DAYS_FAST_MIN','DD_DAYS_FAST_MAX',
            'DD_DAYS_SLOW_MIN','DD_DAYS_SLOW_MAX',
            'DD_SHOW_PRODUCT','DD_SHOW_LISTING','DD_SHOW_SEARCH',
            'DD_FAST_BG','DD_FAST_BORDER','DD_FAST_COLOR','DD_FAST_BOLD',
            'DD_SLOW_BG','DD_SLOW_BORDER','DD_SLOW_COLOR','DD_SLOW_BOLD',
            'DD_OUT_BG','DD_OUT_BORDER','DD_OUT_COLOR','DD_OUT_BOLD',
            'DD_FONT_SIZE','DD_BORDER_RADIUS','DD_BORDER_WIDTH',
            'DD_PADDING_V','DD_PADDING_H','DD_SHOW_ICON','DD_DATE_BOLD',
        ];
        $v = [];
        foreach ($keys as $key) {
            $v[$key] = Configuration::get($key);
        }
        return $v;
    }

    /* -----------------------------------------------------------------------
     * HOOKS FRONT
     * --------------------------------------------------------------------- */

    public function hookHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/deliverydate.css');
    }

    /**
     * Ficha de producto - hook principal en PS8 con temas custom
     */
    public function hookDisplayProductAdditionalInfo($params)
    {
        if (!Configuration::get('DD_SHOW_PRODUCT')) return '';
        return $this->renderDeliveryInfo($params, 'product');
    }

    /**
     * Ficha de producto - hook alternativo (algunos temas usan este)
     * Lo dejamos vacío para evitar duplicados
     */
    public function hookDisplayProductButtons($params)
    {
        return '';
    }

    /**
     * Listados de categoría, búsqueda y homepage
     */
    public function hookDisplayProductPriceBlock($params)
    {
        $type = $params['type'] ?? '';
        if ($type !== 'after_price') return '';

        $controller = isset($this->context->controller->php_self)
            ? $this->context->controller->php_self
            : '';

        // No mostrar en ficha (ya lo hace hookDisplayProductAdditionalInfo)
        if ($controller === 'product') return '';

        if ($controller === 'search' && !Configuration::get('DD_SHOW_SEARCH')) return '';
        if (!Configuration::get('DD_SHOW_LISTING')) return '';

        return $this->renderDeliveryInfo($params, 'listing');
    }

    /* -----------------------------------------------------------------------
     * LÓGICA DE NEGOCIO
     * --------------------------------------------------------------------- */

    private function renderDeliveryInfo($params, string $context = 'product'): string
    {
        $product = $params['product'] ?? null;
        if (!$product) return '';

        $state = $this->getDeliveryState($product);

        if ($state === 'out') {
            return $this->renderBlock('out',
                Configuration::get('DD_ICON_OUT'),
                Configuration::get('DD_LABEL_OUT'),
                '', $context
            );
        }

        $isFast      = ($state === 'fast');
        $daysMin     = (int) Configuration::get($isFast ? 'DD_DAYS_FAST_MIN' : 'DD_DAYS_SLOW_MIN');
        $daysMax     = (int) Configuration::get($isFast ? 'DD_DAYS_FAST_MAX' : 'DD_DAYS_SLOW_MAX');
        $label       = Configuration::get($isFast ? 'DD_LABEL_FAST' : 'DD_LABEL_SLOW');
        $icon        = Configuration::get($isFast ? 'DD_ICON_FAST'  : 'DD_ICON_SLOW');

        $dateMin     = $this->getDeliveryDate($daysMin);
        $dateMax     = $this->getDeliveryDate($daysMax);
        $dateDisplay = ($dateMin === $dateMax) ? $dateMin : $dateMin . ' – ' . $dateMax;

        return $this->renderBlock($state, $icon, $label, $dateDisplay, $context);
    }

    private function renderBlock(string $state, string $icon, string $label, string $date, string $context): string
    {
        $stateUpper = strtoupper($state);
        $bg     = Configuration::get('DD_' . $stateUpper . '_BG');
        $border = Configuration::get('DD_' . $stateUpper . '_BORDER');
        $color  = Configuration::get('DD_' . $stateUpper . '_COLOR');
        $bold   = (bool) Configuration::get('DD_' . $stateUpper . '_BOLD');
        $radius = (int)  Configuration::get('DD_BORDER_RADIUS');
        $bwidth = (int)  Configuration::get('DD_BORDER_WIDTH');
        $padV   = (int)  Configuration::get('DD_PADDING_V');
        $padH   = (int)  Configuration::get('DD_PADDING_H');
        $fsize  = Configuration::get('DD_FONT_SIZE');

        $this->context->smarty->assign([
            'dd_state'     => $state,
            'dd_icon'      => $icon,
            'dd_label'     => $label,
            'dd_date'      => $date,
            'dd_show_icon' => (bool) Configuration::get('DD_SHOW_ICON'),
            'dd_date_bold' => (bool) Configuration::get('DD_DATE_BOLD'),
            'dd_context'   => $context,
            'dd_style'     => sprintf(
                'background:%s;border:%dpx solid %s;color:%s;border-radius:%dpx;padding:%dpx %dpx;font-size:%srem;font-weight:%s;',
                $bg, $bwidth, $border, $color, $radius, $padV, $padH, $fsize,
                $bold ? '700' : '400'
            ),
        ]);

        return $this->display(__FILE__, 'views/templates/hook/deliverydate.tpl');
    }

    private function getDeliveryState($product): string
    {
        if (is_array($product)) {
            $available = (bool) ($product['available_for_order'] ?? false);
            $quantity  = (int)  ($product['quantity'] ?? 0);
            $allowOosp = (bool) ($product['allow_oosp'] ?? false);
        } elseif (is_object($product)) {
            $available = (bool) $product->available_for_order;
            $quantity  = (int)  $product->quantity;
            $allowOosp = (bool) $product->out_of_stock;
        } else {
            return 'out';
        }

        if (!$available) return 'out';
        if ($quantity > 0) return 'fast';
        if ($allowOosp)   return 'slow';
        return 'out';
    }

    private function getDeliveryDate(int $daysOffset): string
    {
        $cutoffHour = (int) Configuration::get('DD_CUTOFF_HOUR');
        $holidays   = $this->getHolidaysList();
        $now        = new DateTime('now');
        $start      = clone $now;

        if ((int) $now->format('H') >= $cutoffHour) {
            $start->modify('+1 day');
        }

        $target = $this->nextWorkday($start, $holidays, $daysOffset);
        return $this->formatDateSpanish($target);
    }

    private function nextWorkday(DateTime $date, array $holidays, int $days): DateTime
    {
        $date  = clone $date;
        $added = 0;
        while ($this->isNonWorkday($date, $holidays)) {
            $date->modify('+1 day');
        }
        while ($added < $days) {
            $date->modify('+1 day');
            if (!$this->isNonWorkday($date, $holidays)) {
                $added++;
            }
        }
        return $date;
    }

    private function isNonWorkday(DateTime $date, array $holidays): bool
    {
        if ((int) $date->format('N') >= 6) return true;
        return in_array($date->format('Y-m-d'), $holidays, true);
    }

    private function getHolidaysList(): array
    {
        $raw = Configuration::get('DD_HOLIDAYS');
        if (empty($raw)) return [];
        $result = [];
        foreach (preg_split('/[\r\n,]+/', $raw) as $item) {
            $item = trim($item);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $item)) {
                $result[] = $item;
            }
        }
        return $result;
    }

    private function formatDateSpanish(DateTime $date): string
    {
        $dias  = [1=>'lunes',2=>'martes',3=>'miércoles',4=>'jueves',5=>'viernes',6=>'sábado',7=>'domingo'];
        $meses = [1=>'enero',2=>'febrero',3=>'marzo',4=>'abril',5=>'mayo',6=>'junio',
                  7=>'julio',8=>'agosto',9=>'septiembre',10=>'octubre',11=>'noviembre',12=>'diciembre'];
        return $dias[(int)$date->format('N')] . ' ' . (int)$date->format('j') . ' de ' . $meses[(int)$date->format('n')];
    }

    // ─── AUTO-UPGRADE §7.1 ───────────────────────────────────────────────────

    private function runAutoUpgrade(): void
    {
        try {
            $installed = (string) Configuration::get('ZEYVRODELIVERYDATE_VERSION');
            if (!$installed || !preg_match('/^\d+\.\d+\.\d+$/', $installed)) {
                $installed = (string) Db::getInstance()->getValue(
                    'SELECT `version` FROM `' . _DB_PREFIX_ . 'module`
                     WHERE `name` = "zeyvro_deliverydate"'
                );
            }
            if (!$installed || !preg_match('/^\d+\.\d+\.\d+$/', $installed)) {
                return;
            }
            $xmlPath = dirname(__FILE__) . '/config.xml';
            if (!file_exists($xmlPath)) { return; }
            $xml = @simplexml_load_file($xmlPath);
            if (!$xml) { return; }
            $target = (string) $xml->version;
            if (!preg_match('/^\d+\.\d+\.\d+$/', $target)) { return; }
            if (version_compare($installed, $target, '>=')) { return; }
            define('ZEYVRODELIVERYDATE_UPGRADING', true);
            $scripts = glob(dirname(__FILE__) . '/upgrade/upgrade-*.php');
            if ($scripts) {
                usort($scripts, function ($a, $b) {
                    $va = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $a);
                    $vb = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $b);
                    return version_compare($va, $vb);
                });
                foreach ($scripts as $script) {
                    $sv = preg_replace('/.*upgrade-(.+)\.php$/', '$1', $script);
                    if (version_compare($sv, $installed, '>') && version_compare($sv, $target, '<=')) {
                        include_once $script;
                        $fn = 'upgrade_module_' . str_replace('.', '_', $sv);
                        if (function_exists($fn) && !$fn($this)) {
                            PrestaShopLogger::addLog(
                                'zeyvro_deliverydate: upgrade script ' . $sv . ' failed',
                                3, null, 'zeyvro_deliverydate', 0, true
                            );
                            return;
                        }
                    }
                }
            }
            Configuration::updateValue('ZEYVRODELIVERYDATE_VERSION', $target);
            Db::getInstance()->execute(
                'UPDATE `' . _DB_PREFIX_ . 'module` SET `version` = "' . pSQL($target) . '"
                 WHERE `name` = "zeyvro_deliverydate"'
            );
            $this->clearAllCaches();
        } catch (\Exception $e) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate auto-upgrade error: ' . $e->getMessage(),
                3, null, 'zeyvro_deliverydate', 0, true
            );
        }
    }

    public function clearAllCaches(): void
    {
        try {
            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }
            @Tools::clearSmartyCache();
            @Media::clearCache();
            if (class_exists('PrestaShopAutoload')) {
                @PrestaShopAutoload::getInstance()->generateIndex();
            }
        } catch (\Throwable $t) {
            // best-effort — never break install/upgrade
        }
    }
}
