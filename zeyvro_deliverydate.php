<?php
/**
 * Zeyvro PrestaShop Module
 *
 * @author    Zeyvro <admin@zeyvro.com>
 * @copyright 2026 Zeyvro
 * @license   https://opensource.org/licenses/MIT  MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

// Guard de OPcache: PRIMERO, antes que cualquier otra clase del módulo (con validate_timestamps=0 el .php viejo
// sigue en memoria tras subir el ZIP y no carga las clases nuevas).
require_once __DIR__ . '/classes/ZeyvroDeliverydateOpcacheGuard.php';
ZeyvroDeliverydateOpcacheGuard::ensure();

require_once __DIR__ . '/classes/ZeyvroModuleTrait.php';
require_once __DIR__ . '/classes/ZeyvroPhoneHome.php';

class Zeyvro_Deliverydate extends Module
{
    use ZeyvroModuleTrait;

    public const ZV_TAB_CLASS = '';
    public const ZV_TAB_NAME = '';
    public const ZV_TAB_ICON = '';
    public const ZV_ADS_VARIANT = 'free';
    public const ZV_SCHEMA_TABV = 'A';
    public const ZV_SCHEMA_KEY = 'ZEYVRODELIVERYDATE_TABV';
    public const ZV_LICENSE_TYPE = 'free';             // v2.1.0: modulo gratis (0 EUR en LemonSqueezy y en la ficha); un solo ZIP, cabecera MIT, con publicidad dinamica
    public const LICENSE_ENABLED = false;              // §9-ter: SIN motor de licencia (modulo gratis)
    // v2.0.14 — plantillas de correo del pedido a las que se añade la fecha estimada (nombre de la plantilla de PrestaShop).
    public const ZV_EMAIL_TEMPLATES = ['order_conf'];
    public const ZV_HOOKS = ['displayHeader', 'displayProductAdditionalInfo', 'displayShoppingCartFooter', 'displayAfterCarrier', 'actionEmailAddAfterContent'];     // auto-reparados por zvEnsureHooks en la siguiente carga del BO
    // v2.0.12 — módulos que ya ponen datos estructurados de la ficha: si alguno está activo, no se añade el JSON-LD de envío.
    public const ZV_SCHEMA_OTHER_MODULES = ['adpmicrodatos'];

    public function __construct()
    {
        $this->name = 'zeyvro_deliverydate';
        $this->tab = 'front_office_features';
        $this->version = '2.1.0';
        $this->author = 'Zeyvro';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => '9.2.1',
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Zeyvro Delivery Date');
        $this->description = $this->l('Shows the estimated delivery date on the product page. Fully customizable.');

        // §7.1 — Auto-upgrade al subir ZIP por BO
        if (defined('_PS_ADMIN_DIR_') && !defined('ZEYVRODELIVERYDATE_UPGRADING')) {
            $this->runAutoUpgrade();
        }
    }

    /* -----------------------------------------------------------------------
     * INSTALACIÓN / DESINSTALACIÓN
     * --------------------------------------------------------------------- */

    public function install(): bool
    {
        $ok = parent::install()
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('displayHeader')
            && $this->registerHook('displayShoppingCartFooter')
            && $this->registerHook('displayAfterCarrier')
            && $this->registerHook('actionEmailAddAfterContent')
            && $this->installConfig();
        if ($ok) {
            $this->clearAllCaches();
            // lista 1 (#670): aviso con dominio y versiones; nunca hace fallar la instalación.
            (new ZeyvroPhoneHome($this, $this->context))->sendInstallNotice('install');
        }

        return $ok;
    }

    public function uninstall(): bool
    {
        return parent::uninstall();
    }

    private function installConfig()
    {
        Configuration::updateValue('DD_CUTOFF_HOUR', 16);
        Configuration::updateValue('DD_HOLIDAYS', '');
        Configuration::updateValue('DD_LABEL_FAST', 'Recíbelo el');
        Configuration::updateValue('DD_LABEL_SLOW', 'Recíbelo entre el');
        Configuration::updateValue('DD_LABEL_OUT', 'Agotado - Consultar disponibilidad');
        Configuration::updateValue('DD_ICON_FAST', '🚚');
        Configuration::updateValue('DD_ICON_SLOW', '📦');
        Configuration::updateValue('DD_ICON_OUT', '⊘');
        Configuration::updateValue('DD_DAYS_FAST_MIN', 1);
        Configuration::updateValue('DD_DAYS_FAST_MAX', 2);
        Configuration::updateValue('DD_DAYS_SLOW_MIN', 3);
        Configuration::updateValue('DD_DAYS_SLOW_MAX', 5);
        Configuration::updateValue('DD_SHOW_PRODUCT', 1);
        Configuration::updateValue('DD_FAST_BG', '#edfaf0');
        Configuration::updateValue('DD_FAST_BORDER', '#b2dfce');
        Configuration::updateValue('DD_FAST_COLOR', '#1a6b3c');
        Configuration::updateValue('DD_FAST_BOLD', 1);
        Configuration::updateValue('DD_SLOW_BG', '#fff8e1');
        Configuration::updateValue('DD_SLOW_BORDER', '#ffe082');
        Configuration::updateValue('DD_SLOW_COLOR', '#7a5100');
        Configuration::updateValue('DD_SLOW_BOLD', 0);
        Configuration::updateValue('DD_OUT_BG', '#fdecea');
        Configuration::updateValue('DD_OUT_BORDER', '#f5c6c2');
        Configuration::updateValue('DD_OUT_COLOR', '#9b1c1c');
        Configuration::updateValue('DD_OUT_BOLD', 0);
        Configuration::updateValue('DD_FONT_SIZE', '0.92');
        Configuration::updateValue('DD_BORDER_RADIUS', 6);
        Configuration::updateValue('DD_BORDER_WIDTH', 1);
        Configuration::updateValue('DD_PADDING_V', 10);
        Configuration::updateValue('DD_PADDING_H', 14);
        Configuration::updateValue('DD_SHOW_ICON', 1);
        Configuration::updateValue('DD_DATE_BOLD', 1);
        Configuration::updateValue('DD_SCHEMA_SHIPPING', 1);
        Configuration::updateValue('DD_HANDLING_DAYS', 1);
        Configuration::updateValue('DD_CARRIER_RULES', '{}');
        Configuration::updateValue('DD_SHOW_CART', 1);
        Configuration::updateValue('DD_SHOW_CHECKOUT', 1);
        Configuration::updateValue('DD_SHOW_EMAIL', 1);
        Configuration::updateValue('DD_SHOW_COUNTDOWN', 1);
        Configuration::updateValue('DD_LABEL_COUNTDOWN', 'Pídelo en las próximas');
        Configuration::updateValue('DD_AUTO_TIMING', 0);
        Configuration::updateValue('DD_AUTO_DAYS', 90);
        Configuration::updateValue('DD_AUTO_MIN_ORDERS', 10);

        return true;
    }

    /* -----------------------------------------------------------------------
     * CONFIGURACIÓN (Back-office)
     * --------------------------------------------------------------------- */

    public function getContent()
    {
        $output = '';

        // v2.0.27 — aviso de instalación de Zeyvro: solo con consentimiento expreso (casilla sin marcar por defecto).
        $phoneHome = new ZeyvroPhoneHome($this, $this->context);
        $phRes = $phoneHome->process(true);
        foreach ($phRes['confirmations'] as $msg) {
            $output .= $this->displayConfirmation($msg);
        }
        foreach ($phRes['errors'] as $msg) {
            $output .= $this->displayError($msg);
        }

        if (Tools::isSubmit('submit_deliverydate')) {
            Configuration::updateValue('DD_CUTOFF_HOUR', (int) Tools::getValue('DD_CUTOFF_HOUR'));
            Configuration::updateValue('DD_HOLIDAYS', Tools::getValue('DD_HOLIDAYS'));
            Configuration::updateValue('DD_LABEL_FAST', Tools::getValue('DD_LABEL_FAST'));
            Configuration::updateValue('DD_LABEL_SLOW', Tools::getValue('DD_LABEL_SLOW'));
            Configuration::updateValue('DD_LABEL_OUT', Tools::getValue('DD_LABEL_OUT'));
            Configuration::updateValue('DD_ICON_FAST', Tools::getValue('DD_ICON_FAST'));
            Configuration::updateValue('DD_ICON_SLOW', Tools::getValue('DD_ICON_SLOW'));
            Configuration::updateValue('DD_ICON_OUT', Tools::getValue('DD_ICON_OUT'));
            Configuration::updateValue('DD_DAYS_FAST_MIN', (int) Tools::getValue('DD_DAYS_FAST_MIN'));
            Configuration::updateValue('DD_DAYS_FAST_MAX', (int) Tools::getValue('DD_DAYS_FAST_MAX'));
            Configuration::updateValue('DD_DAYS_SLOW_MIN', (int) Tools::getValue('DD_DAYS_SLOW_MIN'));
            Configuration::updateValue('DD_DAYS_SLOW_MAX', (int) Tools::getValue('DD_DAYS_SLOW_MAX'));
            Configuration::updateValue('DD_SHOW_PRODUCT', Tools::getValue('DD_SHOW_PRODUCT') ? 1 : 0);
            Configuration::updateValue('DD_FAST_BG', Tools::getValue('DD_FAST_BG'));
            Configuration::updateValue('DD_FAST_BORDER', Tools::getValue('DD_FAST_BORDER'));
            Configuration::updateValue('DD_FAST_COLOR', Tools::getValue('DD_FAST_COLOR'));
            Configuration::updateValue('DD_FAST_BOLD', Tools::getValue('DD_FAST_BOLD') ? 1 : 0);
            Configuration::updateValue('DD_SLOW_BG', Tools::getValue('DD_SLOW_BG'));
            Configuration::updateValue('DD_SLOW_BORDER', Tools::getValue('DD_SLOW_BORDER'));
            Configuration::updateValue('DD_SLOW_COLOR', Tools::getValue('DD_SLOW_COLOR'));
            Configuration::updateValue('DD_SLOW_BOLD', Tools::getValue('DD_SLOW_BOLD') ? 1 : 0);
            Configuration::updateValue('DD_OUT_BG', Tools::getValue('DD_OUT_BG'));
            Configuration::updateValue('DD_OUT_BORDER', Tools::getValue('DD_OUT_BORDER'));
            Configuration::updateValue('DD_OUT_COLOR', Tools::getValue('DD_OUT_COLOR'));
            Configuration::updateValue('DD_OUT_BOLD', Tools::getValue('DD_OUT_BOLD') ? 1 : 0);
            Configuration::updateValue('DD_FONT_SIZE', Tools::getValue('DD_FONT_SIZE'));
            Configuration::updateValue('DD_BORDER_RADIUS', (int) Tools::getValue('DD_BORDER_RADIUS'));
            Configuration::updateValue('DD_BORDER_WIDTH', (int) Tools::getValue('DD_BORDER_WIDTH'));
            Configuration::updateValue('DD_PADDING_V', (int) Tools::getValue('DD_PADDING_V'));
            Configuration::updateValue('DD_PADDING_H', (int) Tools::getValue('DD_PADDING_H'));
            Configuration::updateValue('DD_SHOW_ICON', Tools::getValue('DD_SHOW_ICON') ? 1 : 0);
            Configuration::updateValue('DD_DATE_BOLD', Tools::getValue('DD_DATE_BOLD') ? 1 : 0);
            Configuration::updateValue('DD_SCHEMA_SHIPPING', Tools::getValue('DD_SCHEMA_SHIPPING') ? 1 : 0);
            Configuration::updateValue('DD_HANDLING_DAYS', max(0, min(30, (int) Tools::getValue('DD_HANDLING_DAYS'))));
            Configuration::updateValue('DD_CARRIER_RULES', $this->sanitizeCarrierRules(Tools::getValue('dd_carrier')));
            Configuration::updateValue('DD_SHOW_CART', Tools::getValue('DD_SHOW_CART') ? 1 : 0);
            Configuration::updateValue('DD_SHOW_CHECKOUT', Tools::getValue('DD_SHOW_CHECKOUT') ? 1 : 0);
            Configuration::updateValue('DD_SHOW_EMAIL', Tools::getValue('DD_SHOW_EMAIL') ? 1 : 0);
            Configuration::updateValue('DD_SHOW_COUNTDOWN', Tools::getValue('DD_SHOW_COUNTDOWN') ? 1 : 0);
            Configuration::updateValue('DD_LABEL_COUNTDOWN', Tools::getValue('DD_LABEL_COUNTDOWN'));
            Configuration::updateValue('DD_AUTO_TIMING', Tools::getValue('DD_AUTO_TIMING') ? 1 : 0);
            Configuration::updateValue('DD_AUTO_DAYS', max(7, min(365, (int) Tools::getValue('DD_AUTO_DAYS'))));
            Configuration::updateValue('DD_AUTO_MIN_ORDERS', max(3, min(1000, (int) Tools::getValue('DD_AUTO_MIN_ORDERS'))));
            $this->getAutoStats(true);

            $output .= $this->displayConfirmation($this->l('Configuración guardada correctamente.'));
        }

        $this->context->smarty->assign(array_merge(
            $this->getConfigValues(),
            [
                'module_dir' => $this->_path,
                'dd_schema_other' => $this->activeStructuredDataModule(),
                'dd_carriers' => $this->getCarrierPanelRows(),
                'dd_auto_stats' => $this->getAutoStats(false),
                'form_action' => AdminController::$currentIndex . '&configure=' . $this->name . '&token=' . Tools::getAdminTokenLite('AdminModules'),
            ]
        ));

        // v2.1.0 — panel de publicidad dinamica de Zeyvro (modulo gratis): feed remoto con fallback generico.
        return $output . $this->display(__FILE__, 'views/templates/admin/config.tpl') . $phoneHome->render() . $this->renderZeyvroAds();
    }

    private function getConfigValues(): array
    {
        $keys = [
            'DD_CUTOFF_HOUR', 'DD_HOLIDAYS',
            'DD_LABEL_FAST', 'DD_LABEL_SLOW', 'DD_LABEL_OUT',
            'DD_ICON_FAST', 'DD_ICON_SLOW', 'DD_ICON_OUT',
            'DD_DAYS_FAST_MIN', 'DD_DAYS_FAST_MAX',
            'DD_DAYS_SLOW_MIN', 'DD_DAYS_SLOW_MAX',
            'DD_SHOW_PRODUCT',
            'DD_FAST_BG', 'DD_FAST_BORDER', 'DD_FAST_COLOR', 'DD_FAST_BOLD',
            'DD_SLOW_BG', 'DD_SLOW_BORDER', 'DD_SLOW_COLOR', 'DD_SLOW_BOLD',
            'DD_OUT_BG', 'DD_OUT_BORDER', 'DD_OUT_COLOR', 'DD_OUT_BOLD',
            'DD_FONT_SIZE', 'DD_BORDER_RADIUS', 'DD_BORDER_WIDTH',
            'DD_PADDING_V', 'DD_PADDING_H', 'DD_SHOW_ICON', 'DD_DATE_BOLD',
            'DD_SCHEMA_SHIPPING', 'DD_HANDLING_DAYS',
            'DD_SHOW_CART', 'DD_SHOW_CHECKOUT', 'DD_SHOW_EMAIL',
            'DD_SHOW_COUNTDOWN', 'DD_LABEL_COUNTDOWN',
            'DD_AUTO_TIMING', 'DD_AUTO_DAYS', 'DD_AUTO_MIN_ORDERS',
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

    /**
     * v2.0.14 — Carrito: bloque con la fecha estimada de todo el pedido (DD_SHOW_CART).
     */
    public function hookDisplayShoppingCartFooter($params)
    {
        return Configuration::get('DD_SHOW_CART') ? $this->renderCartInfo($params['cart'] ?? null, 'cart') : '';
    }

    /**
     * v2.0.14 — Checkout, paso de envío (tras la lista de transportistas): el mismo bloque (DD_SHOW_CHECKOUT).
     */
    public function hookDisplayAfterCarrier($params)
    {
        return Configuration::get('DD_SHOW_CHECKOUT') ? $this->renderCartInfo($params['cart'] ?? null, 'checkout') : '';
    }

    /**
     * v2.0.14 — Correos del pedido (ZV_EMAIL_TEMPLATES): añade la fecha estimada al HTML y al texto plano, en el
     * idioma del correo (DD_SHOW_EMAIL). Sin carrito en el contexto (pedido creado desde el BO) no añade nada.
     */
    public function hookActionEmailAddAfterContent($params)
    {
        if (!Configuration::get('DD_SHOW_EMAIL')
            || !in_array((string) ($params['template'] ?? ''), self::ZV_EMAIL_TEMPLATES, true)
            || !isset($params['template_html'])
        ) {
            return;
        }
        $iso = Language::getIsoById((int) ($params['id_lang'] ?? 0));
        $data = $this->cartBlockData($this->context->cart ?? null, $iso ? (string) $iso : null);
        if ($data === null) {
            return;
        }
        $st = strtoupper($data['state']);
        // v2.0.21 — el HTML del bloque vive en views/templates/hook/email.tpl (Smarty); aquí solo se asignan los valores.
        $this->context->smarty->assign([
            'dd_icon' => Configuration::get('DD_SHOW_ICON') && $data['icon'] !== '' ? (string) $data['icon'] : '',
            'dd_label' => (string) $data['label'],
            'dd_date' => (string) $data['date'],
            'dd_email_style' => 'margin:16px auto;max-width:560px;text-align:center;font-family:Arial,sans-serif;font-size:14px;'
                . 'background:' . Configuration::get('DD_' . $st . '_BG') . ';border:1px solid ' . Configuration::get('DD_' . $st . '_BORDER')
                . ';color:' . Configuration::get('DD_' . $st . '_COLOR') . ';border-radius:6px;padding:10px 14px;',
        ]);
        $block = trim($this->display(__FILE__, 'views/templates/hook/email.tpl'));

        $html = (string) $params['template_html'];
        $pos = strripos($html, '</body>');
        $params['template_html'] = $pos === false ? $html . $block : substr($html, 0, $pos) . $block . substr($html, $pos);
        if (isset($params['template_txt'])) {
            $params['template_txt'] = rtrim((string) $params['template_txt']) . "\n\n" . $data['label'] . ($data['date'] !== '' ? ' ' . $data['date'] : '') . "\n";
        }
    }

    public function hookDisplayHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/deliverydate.css');
        // v2.0.17 — la cuenta atrás hasta la hora de corte necesita su JS (DD_SHOW_COUNTDOWN).
        if (Configuration::get('DD_SHOW_COUNTDOWN')) {
            $this->context->controller->addJS($this->_path . 'views/js/deliverydate.js');
        }
    }

    /**
     * Ficha de producto - hook principal en PS8 con temas custom
     */
    public function hookDisplayProductAdditionalInfo($params)
    {
        $block = Configuration::get('DD_SHOW_PRODUCT') ? $this->renderDeliveryInfo($params, 'product') : '';

        return $block . $this->renderShippingSchema($params);
    }

    /* -----------------------------------------------------------------------
     * LÓGICA DE NEGOCIO
     * --------------------------------------------------------------------- */

    /**
     * v2.0.14 — Estado del carrito: «slow» si algún producto pide más unidades que el stock (se puede pedir sin
     * stock), «fast» si todo tiene stock, «out» si el carrito no existe o está vacío.
     */
    private function getCartState($cart): string
    {
        if (!$cart || !Validate::isLoadedObject($cart)) {
            return 'out';
        }
        $products = $cart->getProducts();
        if (!$products) {
            return 'out';
        }
        $state = 'fast';
        foreach ($products as $p) {
            if ((int) ($p['quantity_available'] ?? 0) < (int) ($p['cart_quantity'] ?? 0)) {
                $state = 'slow';
            }
        }

        return $state;
    }

    /**
     * v2.0.14 — Datos del bloque del carrito (estado, icono, etiqueta y fecha o rango) con los plazos del
     * transportista (getTiming). null si el carrito está vacío. $iso fuerza el idioma de la fecha (correos).
     */
    private function cartBlockData($cart, ?string $iso = null): ?array
    {
        $state = $this->getCartState($cart);
        if ($state === 'out') {
            return null;
        }
        $isFast = ($state === 'fast');
        $timing = $this->getTiming($state);
        $dateMin = $this->getDeliveryDate($timing['min'], $timing['cutoff'], $iso);
        $dateMax = $this->getDeliveryDate($timing['max'], $timing['cutoff'], $iso);

        return [
            'state' => $state,
            'icon' => (string) Configuration::get($isFast ? 'DD_ICON_FAST' : 'DD_ICON_SLOW'),
            'label' => (string) Configuration::get($isFast ? 'DD_LABEL_FAST' : 'DD_LABEL_SLOW'),
            'date' => ($dateMin === $dateMax) ? $dateMin : $dateMin . ' – ' . $dateMax,
            'countdown' => $this->secondsToCutoff($timing['cutoff']),
        ];
    }

    /**
     * v2.0.17 — Segundos que faltan hoy hasta la hora de corte. 0 (sin cuenta atrás) si está apagada, si la hora de
     * corte ya pasó o si hoy no es día laborable (sábado, domingo o festivo): ese pedido ya cuenta desde el siguiente
     * día laborable.
     */
    private function secondsToCutoff(int $cutoff): int
    {
        if (!Configuration::get('DD_SHOW_COUNTDOWN')) {
            return 0;
        }
        $now = new DateTime('now');
        if ($this->isNonWorkday($now, $this->getHolidaysList())) {
            return 0;
        }
        $end = clone $now;
        $end->setTime(max(0, min(23, $cutoff)), 0, 0);

        return max(0, $end->getTimestamp() - $now->getTimestamp());
    }

    /**
     * v2.0.14 — Bloque de carrito y checkout: el mismo diseño que la ficha, con la fecha de todo el pedido.
     */
    private function renderCartInfo($cart, string $context): string
    {
        $data = $this->cartBlockData($cart ?: ($this->context->cart ?? null));
        if ($data === null) {
            return '';
        }

        return $this->renderBlock($data['state'], $data['icon'], $data['label'], $data['date'], $context, $data['countdown']);
    }

    private function renderDeliveryInfo($params, string $context = 'product'): string
    {
        $product = $params['product'] ?? null;
        if (!$product) {
            return '';
        }

        $state = $this->getDeliveryState($product);

        if ($state === 'out') {
            return $this->renderBlock('out',
                Configuration::get('DD_ICON_OUT'),
                Configuration::get('DD_LABEL_OUT'),
                '', $context
            );
        }

        $isFast = ($state === 'fast');
        $timing = $this->getTiming($state);
        $daysMin = $timing['min'];
        $daysMax = $timing['max'];
        $label = Configuration::get($isFast ? 'DD_LABEL_FAST' : 'DD_LABEL_SLOW');
        $icon = Configuration::get($isFast ? 'DD_ICON_FAST' : 'DD_ICON_SLOW');

        $dateMin = $this->getDeliveryDate($daysMin, $timing['cutoff']);
        $dateMax = $this->getDeliveryDate($daysMax, $timing['cutoff']);
        $dateDisplay = ($dateMin === $dateMax) ? $dateMin : $dateMin . ' – ' . $dateMax;

        return $this->renderBlock($state, $icon, $label, $dateDisplay, $context, $this->secondsToCutoff($timing['cutoff']));
    }

    private function renderBlock(string $state, string $icon, string $label, string $date, string $context, int $countdown = 0): string
    {
        $stateUpper = strtoupper($state);
        $bg = Configuration::get('DD_' . $stateUpper . '_BG');
        $border = Configuration::get('DD_' . $stateUpper . '_BORDER');
        $color = Configuration::get('DD_' . $stateUpper . '_COLOR');
        $bold = (bool) Configuration::get('DD_' . $stateUpper . '_BOLD');
        $radius = (int) Configuration::get('DD_BORDER_RADIUS');
        $bwidth = (int) Configuration::get('DD_BORDER_WIDTH');
        $padV = (int) Configuration::get('DD_PADDING_V');
        $padH = (int) Configuration::get('DD_PADDING_H');
        $fsize = Configuration::get('DD_FONT_SIZE');

        $this->context->smarty->assign([
            'dd_state' => $state,
            'dd_icon' => $icon,
            'dd_label' => $label,
            'dd_date' => $date,
            'dd_show_icon' => (bool) Configuration::get('DD_SHOW_ICON'),
            'dd_date_bold' => (bool) Configuration::get('DD_DATE_BOLD'),
            'dd_context' => $context,
            'dd_countdown' => $countdown,
            'dd_countdown_label' => (string) Configuration::get('DD_LABEL_COUNTDOWN'),
            'dd_countdown_time' => sprintf('%02d:%02d:%02d', intdiv($countdown, 3600), intdiv($countdown % 3600, 60), $countdown % 60),
            'dd_style' => sprintf(
                'background:%s;border:%dpx solid %s;color:%s;border-radius:%dpx;padding:%dpx %dpx;font-size:%srem;font-weight:%s;',
                $bg, $bwidth, $border, $color, $radius, $padV, $padH, $fsize,
                $bold ? '700' : '400'
            ),
        ]);

        return $this->display(__FILE__, 'views/templates/hook/deliverydate.tpl');
    }

    /**
     * v2.0.12 — Nombre del primer módulo de datos estructurados activo (ZV_SCHEMA_OTHER_MODULES) o ''.
     */
    private function activeStructuredDataModule(): string
    {
        foreach (self::ZV_SCHEMA_OTHER_MODULES as $name) {
            // v2.0.30 — Module::isEnabled() está obsoleto en PS 9 (Validator, Compatibility): misma consulta a mano.
            $idModule = (int) Module::getModuleIdByName($name);
            if ($idModule && (int) Db::getInstance()->getValue(
                'SELECT `id_module` FROM `' . _DB_PREFIX_ . 'module_shop` WHERE `id_module` = ' . $idModule
                . ' AND `id_shop` = ' . (int) $this->context->shop->id
            )) {
                return $name;
            }
        }

        return '';
    }

    /**
     * v2.0.12 — JSON-LD con OfferShippingDetails (handlingTime, transitTime, cutoffTime, businessDays) en la ficha.
     * Una sola vez por petición; nada si está apagado, si otro módulo de datos estructurados está activo o si el
     * producto sale «Agotado».
     */
    private function renderShippingSchema($params): string
    {
        static $done = false;
        if ($done || !Configuration::get('DD_SCHEMA_SHIPPING') || $this->activeStructuredDataModule() !== '') {
            return '';
        }
        $data = $this->buildShippingSchema($params['product'] ?? null);
        if ($data === null) {
            return '';
        }
        $done = true;

        // v2.0.21 — la etiqueta script vive en views/templates/hook/schema.tpl (Smarty); aquí solo se asigna el JSON.
        $this->context->smarty->assign(
            'dd_schema_json',
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)
        );

        return trim($this->display(__FILE__, 'views/templates/hook/schema.tpl'));
    }

    /**
     * Plazos: manipulación 0..DD_HANDLING_DAYS días; tránsito = el resto hasta los días máx. del estado.
     * Devuelve null si no hay producto, está agotado o falta precio.
     */
    private function buildShippingSchema($product): ?array
    {
        if (!$product || !(is_array($product) || is_object($product))) {
            return null;
        }
        $state = $this->getDeliveryState($product);
        if ($state === 'out') {
            return null;
        }
        $get = function ($key) use ($product) {
            if (is_array($product) || $product instanceof ArrayAccess) {
                return $product[$key] ?? null;
            }

            return $product->$key ?? null;
        };
        $price = $get('price_amount');
        $name = $get('name');
        if ($price === null || $price === '' || !$name) {
            return null;
        }

        $isFast = ($state === 'fast');
        $timing = $this->getTiming($state);
        $daysMin = $timing['min'];
        $daysMax = $timing['max'];
        $handlingMax = min(max(0, $timing['prep'] ?? (int) Configuration::get('DD_HANDLING_DAYS')), $daysMax);
        $transitMax = $daysMax - $handlingMax;
        $transitMin = min($daysMin, $transitMax);

        $iso = Country::getIsoById((int) Configuration::get('PS_COUNTRY_DEFAULT'));
        if (!$iso) {
            $iso = (string) ($this->context->country->iso_code ?? '');
        }
        $cutoff = sprintf('%02d:00:00%s', max(0, min(23, $timing['cutoff'])), (new DateTime('now'))->format('P'));
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        $shipping = [
            '@type' => 'OfferShippingDetails',
            'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => $iso],
            'deliveryTime' => [
                '@type' => 'ShippingDeliveryTime',
                'handlingTime' => ['@type' => 'QuantitativeValue', 'minValue' => 0, 'maxValue' => $handlingMax, 'unitCode' => 'DAY'],
                'transitTime' => ['@type' => 'QuantitativeValue', 'minValue' => $transitMin, 'maxValue' => $transitMax, 'unitCode' => 'DAY'],
                'cutoffTime' => $cutoff,
                'businessDays' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => array_map(function ($d) {
                        return 'https://schema.org/' . $d;
                    }, $days),
                ],
            ],
        ];
        $offer = [
            '@type' => 'Offer',
            'price' => (string) $price,
            'priceCurrency' => (string) ($this->context->currency->iso_code ?? ''),
            'availability' => 'https://schema.org/' . ($isFast ? 'InStock' : 'BackOrder'),
            'shippingDetails' => $shipping,
        ];
        $url = $get('url');
        if ($url) {
            $offer['url'] = (string) $url;
        }
        $data = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => (string) $name];
        if ($url) {
            $data['url'] = (string) $url;
        }
        $cover = $get('cover');
        $image = is_array($cover) ? ($cover['bySize']['large_default']['url'] ?? ($cover['large']['url'] ?? null)) : null;
        if ($image) {
            $data['image'] = (string) $image;
        }
        $data['offers'] = $offer;

        return $data;
    }

    /**
     * v2.0.13 — Reglas por transportista: JSON {id_reference: {on, fmin, fmax, smin, smax, cutoff}} en
     * DD_CARRIER_RULES. Un campo ausente hereda el valor general del panel.
     */
    private function getCarrierRules(): array
    {
        $raw = json_decode((string) Configuration::get('DD_CARRIER_RULES'), true);

        return is_array($raw) ? $raw : [];
    }

    /**
     * v2.0.13 — Valida lo enviado por el panel (dd_carrier[id_reference][on|fmin|fmax|smin|smax|cutoff]) y lo
     * devuelve como JSON: días 0-60, hora de corte 0-23, campo vacío = hereda. Solo guarda reglas activas o con datos.
     */
    private function sanitizeCarrierRules($posted): string
    {
        $rules = [];
        if (is_array($posted)) {
            foreach ($posted as $ref => $row) {
                if ((int) $ref <= 0 || !is_array($row)) {
                    continue;
                }
                $rule = [];
                foreach (['fmin', 'fmax', 'smin', 'smax'] as $k) {
                    if (isset($row[$k]) && trim((string) $row[$k]) !== '') {
                        $rule[$k] = max(0, min(60, (int) $row[$k]));
                    }
                }
                if (isset($row['cutoff']) && trim((string) $row['cutoff']) !== '') {
                    $rule['cutoff'] = max(0, min(23, (int) $row['cutoff']));
                }
                $rule['on'] = empty($row['on']) ? 0 : 1;
                if ($rule['on'] || count($rule) > 1) {
                    $rules[(int) $ref] = $rule;
                }
            }
        }

        return (string) json_encode((object) $rules);
    }

    /**
     * v2.0.13 — Transportistas activos de la tienda (con id_reference, que sobrevive a los cambios de tarifa).
     */
    private function getActiveCarriers(): array
    {
        static $cache = null;
        if ($cache === null) {
            $cache = (array) Carrier::getCarriers((int) $this->context->language->id, true, false, false, null, Carrier::ALL_CARRIERS);
        }

        return $cache;
    }

    /**
     * v2.0.13 — Filas del panel: un transportista activo por fila con su regla guardada.
     */
    private function getCarrierPanelRows(): array
    {
        $rules = $this->getCarrierRules();
        $rows = [];
        foreach ($this->getActiveCarriers() as $carrier) {
            $ref = (int) $carrier['id_reference'];
            $r = $rules[$ref] ?? [];
            $rows[$ref] = [
                'ref' => $ref,
                'name' => (string) $carrier['name'],
                'on' => !empty($r['on']),
                'fmin' => $r['fmin'] ?? '',
                'fmax' => $r['fmax'] ?? '',
                'smin' => $r['smin'] ?? '',
                'smax' => $r['smax'] ?? '',
                'cutoff' => $r['cutoff'] ?? '',
            ];
        }

        return array_values($rows);
    }

    /**
     * v2.0.13 — Plazos efectivos del estado (fast/slow): los generales del panel con la regla del transportista
     * encima. Transportista = el del carrito si tiene regla activa; si no, el activo con regla y menos días máx.
     * Sin reglas activas, los generales.
     */
    private function getTiming(string $state): array
    {
        $isFast = ($state === 'fast');
        $minKey = $isFast ? 'fmin' : 'smin';
        $maxKey = $isFast ? 'fmax' : 'smax';
        $min = (int) Configuration::get($isFast ? 'DD_DAYS_FAST_MIN' : 'DD_DAYS_SLOW_MIN');
        $max = (int) Configuration::get($isFast ? 'DD_DAYS_FAST_MAX' : 'DD_DAYS_SLOW_MAX');
        $cutoff = (int) Configuration::get('DD_CUTOFF_HOUR');

        // v2.0.18 — en «fast», los plazos medidos con los pedidos reales (si están activados y hay muestra) sustituyen
        // a los generales; la regla del transportista, más específica, va encima.
        $prep = null;
        if ($isFast) {
            $auto = $this->getAutoTiming();
            if ($auto !== null) {
                $min = $auto['min'];
                $max = $auto['max'];
                $prep = $auto['prep'];
            }
        }

        $rule = $this->pickCarrierRule($maxKey, $max);
        if ($rule !== null) {
            if (isset($rule[$minKey]) || isset($rule[$maxKey])) {
                $prep = null;
            }
            $min = isset($rule[$minKey]) ? (int) $rule[$minKey] : $min;
            $max = isset($rule[$maxKey]) ? (int) $rule[$maxKey] : $max;
            $cutoff = isset($rule['cutoff']) ? (int) $rule['cutoff'] : $cutoff;
        }
        $min = max(0, $min);

        return ['min' => $min, 'max' => max($min, $max), 'cutoff' => $cutoff, 'prep' => $prep];
    }

    private function pickCarrierRule(string $maxKey, int $defaultMax): ?array
    {
        $rules = array_filter($this->getCarrierRules(), function ($r) {
            return is_array($r) && !empty($r['on']);
        });
        if (!$rules) {
            return null;
        }
        $cart = $this->context->cart ?? null;
        if ($cart && Validate::isLoadedObject($cart) && (int) $cart->id_carrier > 0) {
            $carrier = new Carrier((int) $cart->id_carrier);
            if (Validate::isLoadedObject($carrier) && isset($rules[(int) $carrier->id_reference])) {
                return $rules[(int) $carrier->id_reference];
            }
        }
        $active = [];
        foreach ($this->getActiveCarriers() as $carrier) {
            $active[(int) $carrier['id_reference']] = true;
        }
        $best = null;
        $bestMax = 0;
        foreach ($rules as $ref => $r) {
            if (!isset($active[(int) $ref])) {
                continue;
            }
            $max = isset($r[$maxKey]) ? (int) $r[$maxKey] : $defaultMax;
            if ($best === null || $max < $bestMax) {
                $best = $r;
                $bestMax = $max;
            }
        }

        return $best;
    }

    /**
     * v2.0.18 — Plazos «fast» medidos con los pedidos reales: mín. = mediana y máx. = percentil 80 de los días
     * laborables entre el pedido y la entrega. null si está apagado o la muestra es menor que DD_AUTO_MIN_ORDERS.
     * 'prep' = percentil 80 de los días laborables de preparación (pedido → enviado), para el handlingTime.
     */
    private function getAutoTiming(): ?array
    {
        if (!Configuration::get('DD_AUTO_TIMING')) {
            return null;
        }
        $s = $this->getAutoStats(false);
        if ($s === null || (int) $s['n'] < max(1, (int) Configuration::get('DD_AUTO_MIN_ORDERS'))) {
            return null;
        }

        return ['min' => (int) $s['min'], 'max' => (int) $s['max'], 'prep' => (int) $s['prep_max']];
    }

    /**
     * v2.0.18 — Estadística de plazos guardada en DD_AUTO_STATS (JSON). Se recalcula si tiene más de 24 h, si cambió
     * la ventana DD_AUTO_DAYS o si se fuerza (al guardar el panel); como mucho una vez por petición. Si el cálculo
     * falla se queda con la guardada.
     */
    private function getAutoStats(bool $force): ?array
    {
        static $tried = false;
        $stats = json_decode((string) Configuration::get('DD_AUTO_STATS'), true);
        $stats = (is_array($stats) && isset($stats['t'], $stats['n'], $stats['days'])) ? $stats : null;
        $fresh = $stats !== null && (time() - (int) $stats['t']) < 86400
            && (int) $stats['days'] === (int) Configuration::get('DD_AUTO_DAYS');
        if (!$force && ($fresh || $tried)) {
            return $stats;
        }
        $tried = true;
        $new = $this->computeAutoStats();
        if ($new === null) {
            return $stats;
        }
        Configuration::updateValue('DD_AUTO_STATS', (string) json_encode($new));

        return $new;
    }

    /**
     * v2.0.18 — Lee el historial de estados de los pedidos válidos de los últimos DD_AUTO_DAYS días (máx. 500, los
     * más recientes) que pasaron por un estado «enviado» y por uno «entregado», y mide en días laborables
     * (festivos de DD_HOLIDAYS incluidos) preparación (pedido → enviado) y tránsito (enviado → entregado).
     * null si la consulta falla.
     */
    private function computeAutoStats(): ?array
    {
        $days = max(7, min(365, (int) Configuration::get('DD_AUTO_DAYS')));
        $first = function ($flag) {
            return '(SELECT MIN(h.`date_add`) FROM `' . _DB_PREFIX_ . 'order_history` h
                INNER JOIN `' . _DB_PREFIX_ . 'order_state` s ON s.`id_order_state` = h.`id_order_state`
                WHERE h.`id_order` = o.`id_order` AND s.`' . $flag . '` = 1)';
        };
        try {
            $rows = Db::getInstance()->executeS(
                'SELECT o.`date_add` AS d0, ' . $first('shipped') . ' AS d1, ' . $first('delivery') . ' AS d2
                 FROM `' . _DB_PREFIX_ . 'orders` o
                 WHERE o.`valid` = 1 AND o.`date_add` >= DATE_SUB(NOW(), INTERVAL ' . (int) $days . ' DAY)'
                . Shop::addSqlRestriction(false, 'o') . '
                 HAVING d1 IS NOT NULL AND d2 IS NOT NULL
                 ORDER BY o.`id_order` DESC LIMIT 500'
            );
        } catch (Throwable $e) {
            return null;
        }
        if ($rows === false) {
            return null;
        }

        $holidays = $this->getHolidaysList();
        $prep = [];
        $transit = [];
        $total = [];
        foreach ($rows as $r) {
            $t0 = strtotime((string) $r['d0']);
            $t1 = strtotime((string) $r['d1']);
            $t2 = strtotime((string) $r['d2']);
            if (!$t0 || !$t1 || !$t2 || $t1 < $t0 || $t2 < $t1) {
                continue;
            }
            $p = $this->workdaysBetween($t0, $t1, $holidays);
            $t = $this->workdaysBetween($t1, $t2, $holidays);
            $prep[] = $p;
            $transit[] = $t;
            $total[] = $p + $t;
        }
        $min = $this->percentile($total, 0.5);

        return [
            't' => time(),
            'days' => $days,
            'n' => count($total),
            'min' => $min,
            'max' => max($min, $this->percentile($total, 0.8)),
            'prep_med' => $this->percentile($prep, 0.5),
            'prep_max' => $this->percentile($prep, 0.8),
            'transit_med' => $this->percentile($transit, 0.5),
            'transit_max' => $this->percentile($transit, 0.8),
        ];
    }

    /**
     * v2.0.18 — Días laborables (no sábado, domingo ni festivo) que hay desde el día de $from, sin contarlo, hasta
     * el día de $to, contándolo. Tope 60.
     */
    private function workdaysBetween(int $from, int $to, array $holidays): int
    {
        $d = (new DateTime())->setTimestamp($from)->setTime(0, 0, 0);
        $end = (new DateTime())->setTimestamp($to)->setTime(0, 0, 0);
        $count = 0;
        for ($i = 0; $i < 400 && $count < 60; ++$i) {
            $d->modify('+1 day');
            if ($d > $end) {
                break;
            }
            if (!$this->isNonWorkday($d, $holidays)) {
                ++$count;
            }
        }

        return $count;
    }

    /**
     * v2.0.18 — Percentil $p (0-1) por rango más cercano de una lista de enteros; 0 si la lista está vacía. Tope 60.
     */
    private function percentile(array $values, float $p): int
    {
        $n = count($values);
        if ($n === 0) {
            return 0;
        }
        sort($values);

        return max(0, min(60, (int) $values[max(0, (int) ceil($p * $n) - 1)]));
    }

    private function getDeliveryState($product): string
    {
        if (is_array($product)) {
            $available = (bool) ($product['available_for_order'] ?? false);
            $quantity = (int) ($product['quantity'] ?? 0);
            $allowOosp = (bool) ($product['allow_oosp'] ?? false);
        } elseif (is_object($product)) {
            $available = (bool) $product->available_for_order;
            $quantity = (int) $product->quantity;
            // v2.0.7 — out_of_stock crudo vale 2 («por defecto»): la disponibilidad real sale de la
            // configuración de la tienda (PS_ORDER_OUT_OF_STOCK), igual que allow_oosp en la rama de array.
            $allowOosp = (bool) Product::isAvailableWhenOutOfStock((int) $product->out_of_stock);
        } else {
            return 'out';
        }

        if (!$available) {
            return 'out';
        }
        if ($quantity > 0) {
            return 'fast';
        }
        if ($allowOosp) {
            return 'slow';
        }

        return 'out';
    }

    private function getDeliveryDate(int $daysOffset, ?int $cutoffOverride = null, ?string $iso = null): string
    {
        $cutoffHour = $cutoffOverride ?? (int) Configuration::get('DD_CUTOFF_HOUR');
        $holidays = $this->getHolidaysList();
        $now = new DateTime('now');
        $start = clone $now;

        if ((int) $now->format('H') >= $cutoffHour) {
            $start->modify('+1 day');
        }

        $target = $this->nextWorkday($start, $holidays, $daysOffset);

        return $this->formatDate($target, $iso);
    }

    private function nextWorkday(DateTime $date, array $holidays, int $days): DateTime
    {
        $date = clone $date;
        $added = 0;
        while ($this->isNonWorkday($date, $holidays)) {
            $date->modify('+1 day');
        }
        while ($added < $days) {
            $date->modify('+1 day');
            if (!$this->isNonWorkday($date, $holidays)) {
                ++$added;
            }
        }

        return $date;
    }

    private function isNonWorkday(DateTime $date, array $holidays): bool
    {
        if ((int) $date->format('N') >= 6) {
            return true;
        }

        return in_array($date->format('Y-m-d'), $holidays, true);
    }

    private function getHolidaysList(): array
    {
        $raw = Configuration::get('DD_HOLIDAYS');
        if (empty($raw)) {
            return [];
        }
        $result = [];
        foreach (preg_split('/[\r\n,]+/', $raw) as $item) {
            $item = trim($item);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $item)) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * v2.0.10 — Fecha en el idioma de la tienda (el de la petición: $context->language). Idiomas con nombres
     * de día y mes propios: es, en, fr, de, it, pt, nl. Cualquier otro idioma sale en inglés; sin idioma en el
     * contexto, en español (el comportamiento de siempre).
     */
    private function formatDate(DateTime $date, ?string $isoOverride = null): string
    {
        $iso = strtolower((string) ($isoOverride ?? ($this->context->language->iso_code ?? '')));
        if ($iso === '') {
            $iso = 'es';
        }

        $names = [
            'es' => [
                'pattern' => '{d} {j} de {m}',
                'days' => [1 => 'lunes', 2 => 'martes', 3 => 'miércoles', 4 => 'jueves', 5 => 'viernes', 6 => 'sábado', 7 => 'domingo'],
                'months' => [1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio',
                    7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'],
            ],
            'en' => [
                'pattern' => '{d} {j} {m}',
                'days' => [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'],
                'months' => [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
                    7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'],
            ],
            'fr' => [
                'pattern' => '{d} {j} {m}',
                'days' => [1 => 'lundi', 2 => 'mardi', 3 => 'mercredi', 4 => 'jeudi', 5 => 'vendredi', 6 => 'samedi', 7 => 'dimanche'],
                'months' => [1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
                    7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'],
            ],
            'de' => [
                'pattern' => '{d}, {j}. {m}',
                'days' => [1 => 'Montag', 2 => 'Dienstag', 3 => 'Mittwoch', 4 => 'Donnerstag', 5 => 'Freitag', 6 => 'Samstag', 7 => 'Sonntag'],
                'months' => [1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni',
                    7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember'],
            ],
            'it' => [
                'pattern' => '{d} {j} {m}',
                'days' => [1 => 'lunedì', 2 => 'martedì', 3 => 'mercoledì', 4 => 'giovedì', 5 => 'venerdì', 6 => 'sabato', 7 => 'domenica'],
                'months' => [1 => 'gennaio', 2 => 'febbraio', 3 => 'marzo', 4 => 'aprile', 5 => 'maggio', 6 => 'giugno',
                    7 => 'luglio', 8 => 'agosto', 9 => 'settembre', 10 => 'ottobre', 11 => 'novembre', 12 => 'dicembre'],
            ],
            'pt' => [
                'pattern' => '{d}, {j} de {m}',
                'days' => [1 => 'segunda-feira', 2 => 'terça-feira', 3 => 'quarta-feira', 4 => 'quinta-feira', 5 => 'sexta-feira', 6 => 'sábado', 7 => 'domingo'],
                'months' => [1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril', 5 => 'maio', 6 => 'junho',
                    7 => 'julho', 8 => 'agosto', 9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro'],
            ],
            'nl' => [
                'pattern' => '{d} {j} {m}',
                'days' => [1 => 'maandag', 2 => 'dinsdag', 3 => 'woensdag', 4 => 'donderdag', 5 => 'vrijdag', 6 => 'zaterdag', 7 => 'zondag'],
                'months' => [1 => 'januari', 2 => 'februari', 3 => 'maart', 4 => 'april', 5 => 'mei', 6 => 'juni',
                    7 => 'juli', 8 => 'augustus', 9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'december'],
            ],
        ];
        $lang = $names[$iso] ?? $names['en'];

        return strtr($lang['pattern'], [
            '{d}' => $lang['days'][(int) $date->format('N')],
            '{j}' => (string) (int) $date->format('j'),
            '{m}' => $lang['months'][(int) $date->format('n')],
        ]);
    }

    /**
     * v2.0.19 — ÚNICA puerta de las funciones Pro (datos estructurados de envío, transportista, carrito/checkout/correo,
     * cuenta atrás, plazos reales). true = la función Pro puede funcionar. El Core nunca la consulta. Esta versión NO
     * incluye motor de licencia (§9-ter: precio < 100-120 EUR) y LICENSE_ENABLED es false en el ZIP de venta y en el
     * -nolic: todo lo Pro queda activo. Si algún día se activa el motor, la comprobación de la clave va aquí.
     */
    public static function canUsePro(): bool
    {
        return true;
    }

    /**
     * v2.0.19 — true en un build con licencia; el build parchea LICENSE_ENABLED a false en el -nolic. Va en un método
     * para que el análisis estático no lo trate como condición constante.
     */
    public static function licenseEnabled(): bool
    {
        return self::LICENSE_ENABLED;
    }

    // ─── AUTO-UPGRADE §7.1 ───────────────────────────────────────────────────

    private function runAutoUpgrade(): void
    {
        // v2.0.6 — En la gestión de módulos del BO (subir el ZIP, «Actualizar»…) el core ya ejecuta él mismo los
        // upgrade/*.php. Adelantarlos aquí hace que PS 9.1 los vea duplicados (Module::runUpgradeModule) y responda
        // status=false aunque la actualización se haya hecho. En el resto de peticiones del BO sigue igual: PS 9.0.0
        // no aplica los upgrade/*.php al subir el ZIP y es esto lo que lo cubre.
        if (self::isModuleManagerRequest()) {
            return;
        }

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
            if (!file_exists($xmlPath)) {
                return;
            }
            $xml = @simplexml_load_file($xmlPath);
            if (!$xml) {
                return;
            }
            $target = (string) $xml->version;
            if (!preg_match('/^\d+\.\d+\.\d+$/', $target)) {
                return;
            }
            if (version_compare($installed, $target, '>=')) {
                return;
            }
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
                                3, null, 'ZeyvroDeliverydate', 0, true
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
        } catch (Throwable $t) {
            PrestaShopLogger::addLog(
                'zeyvro_deliverydate auto-upgrade error: ' . $t->getMessage(),
                3, null, 'ZeyvroDeliverydate', 0, true
            );
        }
    }

    /**
     * true = la petición actual es la gestión de módulos del BO (rutas Symfony /improve/modules/…:
     * admin_module_import, admin_module_manage_action, admin_module_manage_update_all…), donde
     * ModuleManager ya ejecuta los upgrade/*.php.
     */
    private static function isModuleManagerRequest(): bool
    {
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';

        return strpos($uri, '/improve/modules/') !== false;
    }
}
