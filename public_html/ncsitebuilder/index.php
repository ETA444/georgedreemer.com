<?php
	if (version_compare(PHP_VERSION, '5.3.3') < 0) {
		echo "Your PHP version is outdated for this website. Please update PHP version to 5.6 or higher.";
		exit();
	}
	if (function_exists('apc_clear_cache')) apc_clear_cache();
	if((isset($_COOKIE['WB_SITE_DEBUG_MODE']) && $_COOKIE['WB_SITE_DEBUG_MODE']) || (isset($_SERVER['HTTP_X_DBG_LOG_ALL_ERRORS']) && $_SERVER['HTTP_X_DBG_LOG_ALL_ERRORS'])) { error_reporting(E_ALL); @ini_set('display_errors', true); }
	if (!@session_id()) @session_start();
	$tz = @date_default_timezone_get(); @date_default_timezone_set($tz ? $tz : 'UTC');
	require_once dirname(__FILE__).'/polyfill.php';
	$siteState = (object) array(
	'hostingPlan' => 'full',
	'upgradeUrl' => '',
	'whitelabel' => true
);


class PluginDescriptorHandler {
	/** @var string */
	private $path;
	/** @var ?object{a:array<string,true>,b:array<string,true>,c:array<string,string[]>,d:string,e:string,f:int} */
	private $data;

	/** @param string $path */
	private function __construct($path) {
		$this->path = $path;
	}

	/** @return bool */
	public function isValid() {
		return is_file($this->path);
	}

	/**
	 * @param object{hostingPlan:string,upgradeUrl:string,whitelabel:bool} $siteState
	 * @return bool
	 */
	public function load($siteState) {
		/** @var ?object{b2b2c:?object,a:array<string,true>,b:array<string,true>,c:array<string,string[]>,d:string,e:string,f:int} */
		$pd = @json_decode(@file_get_contents($this->path));
		if (!is_object($pd)) return false;

		$expectedHash = isset($pd->{'e'}) ? $pd->{'e'} : '';
		unset($pd->{'e'});
		$hash = sha1('sfh02a35gyhz0a33498g048qt3p048'.json_encode($pd));
		if ($expectedHash !== $hash) return false;

		if (substr($siteState->{'hostingPlan'}, 0, 7) == ':b2b2c:'
				&& isset($pd->{'b2b2c'})
				&& is_object($pd->{'b2b2c'})) {
			$planId = substr($siteState->{'hostingPlan'}, 7);
			if (isset($pd->{'b2b2c_'.$planId}) && is_object($pd->{'b2b2c_'.$planId})) {
				$this->data = $pd->{'b2b2c_'.$planId};
			} else {
				$this->data = $pd->{'b2b2c'};
			}
		} else {
			$this->data = $pd;
		}
		if (!empty($siteState->{'upgradeUrl'})) {
			$this->data->{'d'} = $siteState->{'upgradeUrl'};
		}
		return true;
	}

	/** @return int */
	public function getMaxMenuItems() {
		return isset($this->data->{'f'}) ? $this->data->{'f'} : 0;
	}

	/**
	 * @param string $out
	 * @param bool $preview
	 * @return string
	 */
	public function handle($out, $preview) {
		$availablePlugins = isset($this->data->{'a'}) ? $this->data->{'a'} : null;
		$planMap = isset($this->data->{'c'}) ? $this->data->{'c'} : ((object) array());
		$upgradeUrl = isset($this->data->{'d'}) ? $this->data->{'d'} : '';

		if (!empty($availablePlugins)) {
			$smallPlugins = array_flip([ // this may be changed to automatic plugin element size detection in the future
				"Line", "Button", "Menu", "Languages", "StoreCart", "BookmarksShare", "FacebookLike",
				"2checkout", "7_connect", "alipay", "assist", "bank_transfer", "baokim", "bepaid", "braintree",
				"BuyNow", "cash_on_delivery", "click", "coinpayments", "dragonpay", "easypay", "effect",
				"epaybg", "epayco", "epsilon", "expresspay", "gestpay", "getbutton", "gplus_badge",
				"gplus_like", "hipay", "yandex_kassa", "ideal_payment", "iyzico", "klama", "libelula",
				"linepay", "liqpay", "mellat", "mercado", "mobilpay", "mollie", "mpesa", "odnoklassniki_share",
				"olark", "pagseguro", "payfast", "paytr", "paytrail", "payu", "payumoney", "platron", "qiwi",
				"qiwi_kz", "redsys", "robokassa", "skrill", "smartarget", "stripe", "tawkto",
				"vkontakte_comment", "vkontakte_like", "webmoney_button", "webmoney_widget", "webpay", "wp",
				"zopim", "pinterest", "pagopar", "cmi", "artpay",
			]);
			$preg_clb = function($m) use ($availablePlugins, $planMap, $upgradeUrl, $smallPlugins, $preview) {
				$pluginId = $m[1];
				if (empty($availablePlugins) || (isset($availablePlugins->{$pluginId}) && $availablePlugins->{$pluginId})) {
					return $m[0];
				}
				$r = substr($m[0], 0, -1);
				$outside = isset($smallPlugins[$pluginId]);
				$parentCss = $outside ? 'overflow:visible;' : '';
				$linkCss = $outside ? 'right:-3px;top:-3px;transform:translate(0,-100%);' : 'right:0;top:0;';
				$linkCss .= 'font: normal 14px &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif;';
				$featureName = $pluginId;
				$isMenuItem = ($featureName === 'Menu Items');
				if ($isMenuItem) $pluginId = 'Menu';
				if ($preview) {
					$msg = htmlspecialchars(json_encode(['action' => 'showPlanUpgradeDialog', 'plugin' => $pluginId]));
					$link = ' href="javascript:void(0)"'
						.' onclick="'
							.'event.stopPropagation();'
							.'event.preventDefault();'
							.'window.parent.postMessage('.$msg.');'
							.'return false;'
						.'"';
				} else {
					$link = empty($upgradeUrl) ? '' : (
						' href="'.htmlspecialchars($upgradeUrl).'"'
						.' target="_blank"'
						.' onclick="event.stopPropagation();event.returnValue=true;return true;"'
					);
					$minPlan = isset($planMap->{$pluginId}[0]) ? $planMap->{$pluginId}[0] : 'Business';
					$planName = isset($planMap->{$featureName}[1]) ? $planMap->{$featureName}[1] : $featureName;
					$link = str_replace('__MIN_PLAN__', rawurlencode($minPlan), $link);
					$link = str_replace('__PLAN_FEATURE__', rawurlencode($planName), $link);
					$link = str_replace('__UTM_CAMPAIGN__', rawurlencode('plugin-'.strtolower(str_replace('_', '-', $pluginId))), $link);
					$link = str_replace('__UTM_CONTENT__', rawurlencode($_SERVER['HTTP_HOST']), $link);
				}

				// WARNING: if modifying styles - make sure to update importer, since it identifies premium elements by "outline: 3px solid #ff7600;" style
				$r .= ' style="outline: 3px solid #ff7600;'.$parentCss.'" >'
					.'<a'.$link.' style="position:absolute;'.$linkCss.'z-index:1;border:1px solid #FFF;background:#ff7600;color:#FFF;padding:4px;text-decoration:none;">'
						.($isMenuItem ? '' : '<i class="fa fa-star"></i>&nbsp;')
						.htmlspecialchars(\SiteModule::__('This plugin requires upgrade'))
					.'</a>'
					.'<a'.$link.' style="position:absolute;left:0;top:0;right:0;bottom:0;z-index:1;display:block;"></a>';
				return $r;
			};
			$newOut = preg_replace_callback('#<[^>]+data-plugin="([^"]+)"[^>]*>#isu', $preg_clb, $out);
			if ($newOut === null && in_array(preg_last_error(), array(PREG_BAD_UTF8_ERROR, PREG_BAD_UTF8_OFFSET_ERROR))) {
				// there can be regex error with 'u' flag, so we try without it
				$out = preg_replace_callback('#<[^>]+data-plugin="([^"]+)"[^>]*>#is', $preg_clb, $out);
			} else {
				$out = $newOut;
			}
			if (!(empty($availablePlugins) || (isset($availablePlugins->{'Form'}) && $availablePlugins->{'Form'}))) {
				$out = preg_replace('/<input type="hidden" name="wb_form_(id|uuid)"[^>]*>/isuU', '', $out);
			}
		}

		return $out;
	}

	/**
	 * @param string $path
	 * @return self
	 */
	public static function fromPath($path) {
		return new self($path);
	}
}

	$pd = PluginDescriptorHandler::fromPath(dirname(__FILE__).'/pd.json');
	$pages = array(
		array(
			'id' => 'a18bddd8a85d044c01bbabaae5d84e6b',
			'alias' => 'm',
			'file' => 'a18bddd8a85d044c01bbabaae5d84e6b.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a1a20fda19b2000cf9270171a92a5587',
			'alias' => '',
			'file' => 'a1a20fda19b2000cf9270171a92a5587.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a18bddd8a85d031c03b1af770b1fc6b6',
			'alias' => 'hobbies',
			'file' => 'a18bddd8a85d031c03b1af770b1fc6b6.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a18bddd8a85d05531bf2b97cfabf9ffd',
			'alias' => 'work/thoughtbubble',
			'file' => 'a18bddd8a85d05531bf2b97cfabf9ffd.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a19fc1fe9132006814d8c14872db06eb',
			'alias' => 'OLD-skipschoolmakemoney',
			'file' => 'a19fc1fe9132006814d8c14872db06eb.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a18bddd8a85d011b0a2fe2a90c538c8d',
			'alias' => 'OLD-skipschoolmakemoney-1',
			'file' => 'a18bddd8a85d011b0a2fe2a90c538c8d.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a1a213afe21f008f4843ef0ce17d5b56',
			'alias' => 'work/skipschoolmakemoney',
			'file' => 'a1a213afe21f008f4843ef0ce17d5b56.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a18bddd8a85d0259fb1585dbb509cff8',
			'alias' => 'OLD-DREEMCORP',
			'file' => 'a18bddd8a85d0259fb1585dbb509cff8.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a1a21456ab8f0005d0723ee624ec2620',
			'alias' => 'work/dreemcorp',
			'file' => 'a1a21456ab8f0005d0723ee624ec2620.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a1a01e5f44000071bc973da1ec13cbfc',
			'alias' => 'datasafari',
			'file' => 'a1a01e5f44000071bc973da1ec13cbfc.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a1a21458671f00f27e4a1d03840650d1',
			'alias' => 'work/datasafari',
			'file' => 'a1a21458671f00f27e4a1d03840650d1.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a1a06787c97900e02e56b45a98c7fa9d',
			'alias' => 'cryptopandemic',
			'file' => 'a1a06787c97900e02e56b45a98c7fa9d.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a1a2145aeb00002c5a649aa5de5e0788',
			'alias' => 'work/cryptopandemic',
			'file' => 'a1a2145aeb00002c5a649aa5de5e0788.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a1a10ba37c9800b11f76098bcc91fa4b',
			'alias' => 'education',
			'file' => 'a1a10ba37c9800b11f76098bcc91fa4b.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		),
		array(
			'id' => 'a1a2145d188d0044e688f0a1b6dde831',
			'alias' => 'education/masters',
			'file' => 'a1a2145d188d0044e688f0a1b6dde831.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a1a2145eb530004f8a2531691832ee2c',
			'alias' => 'education/bachelors',
			'file' => 'a1a2145eb530004f8a2531691832ee2c.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => null
		),
		array(
			'id' => 'a18bddd8a85d00f1870d4bc44fd15f7b',
			'alias' => 'OLD-Landing-page',
			'file' => 'a18bddd8a85d00f1870d4bc44fd15f7b.php',
			'controllers' => array(),
			'type' => 0,
			'auth' => array(
				'login' => '4242',
				'hash' => '$2y$10$kZTUTIvmjM6eYKSgURsMFumofEX2N35OExfjOf.8FDTi50/wrKysS',
				'realm' => 'wbf6129eb679'
			)
		)
	);
	$forms = array(
		'a18bddd8a85d00f1870d4bc44fd15f7b' => array(
			'a6d5703b' => array(
				'email' => 'georgedreemer@dreemcorp.com; georgedreemer@proton.me; g.r.dreemer@gmail.com',
				'emailFrom' => 'no-reply@georgedreemer.com',
				'subject' => '[ ! ] GeorgeDreemer.com Message',
				'sentMessage' => 'Thank you for your message! We will be in touch as soon as possible.',
				'sendCopyToSender' => false,
				'object' => '',
				'objectRenderer' => '',
				'loggingHandler' => '',
				'smtpEnable' => false,
				'smtpHost' => null,
				'smtpPort' => null,
				'smtpEncryption' => null,
				'smtpUsername' => null,
				'smtpPassword' => null,
				'recVersion' => 'v2',
				'recSiteKey' => '6LeUbBQjAAAAAHLKy2ykDPfp_kjCj0eHf_-Xrxf2',
				'recSecretKey' => '6LeUbBQjAAAAAFmiJ6ZBeFZWRuikFngHIE4uxMJu',
				'useGclidCapture' => false,
				'maxFileSizeTotal' => 2,
				'postUrl' => '',
				'redirectUrl' => null,
				'webhookUrl' => null,
				'brandId' => '87101',
				'fields' => array(
					array(
						'fidx' => '0',
						'name' => 'Name',
						'default' => '',
						'type' => 'input',
						'enabled' => 1,
						'required' => 1,
						'settings' => array(
							'lengthMin' => 0,
							'lengthMax' => 255
						)
					),
					array(
						'fidx' => '1',
						'name' => 'E-mail',
						'default' => '',
						'type' => 'input',
						'enabled' => 1,
						'required' => 1,
						'settings' => array(
							'lengthMin' => 0,
							'lengthMax' => 255
						)
					),
					array(
						'fidx' => '2',
						'name' => 'Message',
						'default' => '',
						'type' => 'textarea',
						'enabled' => 1,
						'required' => 1,
						'settings' => array(
							'textareaRow' => 4
						)
					)
				),
				'telegramApiToken' => '',
				'telegramChatId' => '',
				'formSendType' => 'email'
			)
		)
	);
	$langs = null;
	$def_lang = null;
	$base_lang = 'en';
	$site_id = 'a6bf24d62389c5c29a904041a1dc6f8f9524fe4cc2e47b79f80bba06ae154069cfd05c7cbb53bf4c';
	${'sitemapUrls'} = array(
		'https://georgedreemer.com/',
		'https://georgedreemer.com/work/thoughtbubble',
		'https://georgedreemer.com/work/skipschoolmakemoney',
		'https://georgedreemer.com/work/dreemcorp',
		'https://georgedreemer.com/work/datasafari',
		'https://georgedreemer.com/work/cryptopandemic',
		'https://georgedreemer.com/education/masters',
		'https://georgedreemer.com/education/bachelors'
	);
	${'redirectItems'} = array();
	$websiteUID = 'a6bf24d62389c5c29a904041a1dc6f8f9524fe4cc2e47b79f80bba06ae154069cfd05c7cbb53bf4c';
	$base_dir = dirname(__FILE__);
	$base_url = '/';
	$user_domain = 'georgedreemer.com';
	$pretty_domain = 'georgedreemer.com';
	$home_page = 'a1a20fda19b2000cf9270171a92a5587';
	$mod_rewrite = true;
	$show_comments = false;
	$ga_code = (is_file($ga_code_file = dirname(__FILE__).'/ga_code') ? file_get_contents($ga_code_file) : null);
	require_once dirname(__FILE__).'/src/forms/FormNavigation.php';
	require_once dirname(__FILE__).'/src/forms/FormModuleInquiries.php';
	require_once dirname(__FILE__).'/src/forms/FormModuleInquiriesField.php';
	require_once dirname(__FILE__).'/src/forms/FormModule.php';
	require_once dirname(__FILE__).'/src/forms/FormInquiriesApi.php';
	require_once dirname(__FILE__).'/src/SiteInfo.php';
	require_once dirname(__FILE__).'/src/SiteModule.php';
	require_once dirname(__FILE__).'/functions.inc.php';
	$siteInfo = SiteInfo::build(array('siteId' => $site_id, 'websiteUID' => $websiteUID, 'domain' => $user_domain, 'prettyDomain' => $pretty_domain, 'homePageId' => $home_page, 'baseDir' => $base_dir, 'baseUrl' => $base_url, 'defLang' => $def_lang, 'baseLang' => $base_lang, 'langs' => $langs, 'pages' => $pages, 'forms' => $forms, 'modRewrite' => $mod_rewrite, 'gaCode' => $ga_code, 'gaAnonymizeIp' => false, 'port' => null, 'pathPrefix' => null, 'useTrailingSlashes' => false, 'disableFormSending' => false,));
	$requestInfo = SiteRequestInfo::build(array('requestUri' => getRequestUri($siteInfo->baseUrl),));
	FormModule::init(array(), $siteInfo);
	SiteModule::init(null, $siteInfo);
	checkSiteRedirects($siteInfo, $requestInfo, ${'redirectItems'});
	list($page_id, $lang, $urlArgs, $route) = parse_uri($siteInfo, $requestInfo);
	$page404 = $pageMaint = null;
	foreach ($pages as $k => $p) {
		if ($p['type'] === 2) $page404 = $p;
		if ($p['type'] === 3) $pageMaint = $p;
	}
	$preview = false;
	$requestInfo->{'page'} = (isset($pages[$page_id]) ? $pages[$page_id] : null);
	$requestInfo->{'lang'} = $lang;
	$requestInfo->{'urlArgs'} = $urlArgs;
	$requestInfo->{'route'} = $route;
	handleTrailingSlashRedirect($siteInfo, $requestInfo, ["css","dat","fonts","gallery","gallery_gen","js","phpmailer","phpseclib","src"]);
	SiteModule::setLang($requestInfo->{'lang'}, $base_lang);
	SiteModule::initTranslations(array(
		'-' => array(
			'Edit Website' => 'Edit Website',
			'Not found' => 'Not found',
			'This plugin requires upgrade' => 'This plugin requires upgrade',
			'There was a problem submitting your form. This can happen when you leave a page open for a long time. Please refresh and try again.' => 'There was a problem submitting your form. This can happen when you leave a page open for a long time. Please refresh and try again.',
			'Form sending failed' => 'Form sending failed',
			'Form was not sent, are you a robot?' => 'Form was not sent, are you a robot?',
			'Please accept cookie consent to submit the form' => 'Please accept cookie consent to submit the form',
			'File %s is too big' => 'File %s is too big',
			'File %s could not be uploaded for sending' => 'File %s could not be uploaded for sending',
			'Total size of attachments must not exceed %s MB' => 'Total size of attachments must not exceed %s MB',
			'Field %s is not present' => 'Field %s is not present',
			'Failed to create a directory for attachments' => 'Failed to create a directory for attachments',
			'Attachments inode on the server is not a directory' => 'Attachments inode on the server is not a directory',
			'Failed to move uploaded file to attachments directory' => 'Failed to move uploaded file to attachments directory',
			'Receiver not specified' => 'Receiver not specified',
			'Form sending from preview is not available' => 'Form sending from preview is not available',
			'Max file size (Mb): %s' => 'Max file size (Mb): %s',
			'Max number of files: 1' => 'Max number of files: 1',
			'You exceed number of files' => 'You exceeded number of files',
			'I\'m not a robot' => 'I\'m not a robot',
			'Captcha is not available in preview' => 'Captcha is not available in preview',
			'Submit' => 'Submit'
		)
	));
	if (!isHttps() && !headers_sent()) {
		header('Status: 301 Moved Permanently');
		header('Location: '.getCurrUrl(false, 'https'), true, 301);
		exit();
	}


class MenuElement {
	static function setMax($value) {
		self::$maxItems = $value;
	}

	static function render($tree) {
		self::renderItems($tree->{'items'}, 0, $tree->{'type'}, $tree->{'dir'});
	}

	static function renderItems($items, $level, $type, $dir) {
		if (empty($items))
			return;
		self::renderTag("ul", array(
			"class" => $level ? null : $type,
			"dir" => $level ? null : $dir,
		));
		foreach ($items as $item) {
			$liAttrs = array(
				"class" => isset($item->{'class'}) ? $item->{'class'} : null,
				"data-anchor" => isset($item->{'anchor'}) ? $item->{'anchor'} : null,
				"title" => isset($item->{'title'}) ? htmlspecialchars($item->{'title'}) : null,
				"data-wb-anim-entry-time" => isset($item->{'animTime'}) ? $item->{'animTime'} : null,
				"data-wb-anim-entry-delay" => isset($item->{'animDelay'}) ? $item->{'animDelay'} : null,
			);
			$aAttrs = array(
				"href" => isset($item->{'href'}) ? $item->{'href'} : null,
				"target" => isset($item->{'target'}) ? $item->{'target'} : null,
				"data-popup" => isset($item->{'popup'}) ? $item->{'popup'} : null,
			);
			$exceeded = self::$maxItems && isset($item->{'id'}) && $item->{'id'} > self::$maxItems;
			if ($exceeded) {
				$liAttrs["class"] = trim($liAttrs["class"] . " wb-menu-item-exceeded");
				$aAttrs["href"] = 'javascript:void(0)';
				$aAttrs["target"] = null;
				$aAttrs["data-popup"] = null;
				$item->{'icon'} = "star";
				$item->{'iconAlign'} = "left";
				$liAttrs["data-plugin"] = "Menu Items";
			}
			self::renderTag("li", $liAttrs);
			self::renderTag("a", $aAttrs);
			if (isset($item->{'icon'}) && $item->{'iconAlign'} === "left") {
				self::renderIcon($item->{'icon'});
				echo '&nbsp;';
			}
			if ($exceeded) echo '<span>';
			echo $item->{'name'};
			if ($exceeded) echo '</span>';
			if (isset($item->{'icon'}) && $item->{'iconAlign'} === "right") {
				echo '&nbsp;';
				self::renderIcon($item->{'icon'});
			}
			echo '</a>';
			if (isset($item->{'children'}))
				self::renderItems($item->{'children'}, $level + 1, $type, $dir);
			echo '</li>';
		}
		echo '</ul>';
	}

	static $maxItems = 0;

	static function renderIcon($icon) {
		if (empty($icon))
			return;
		if (strpos($icon, "<") !== false)
			echo $icon;
		else {
			self::renderTag('i', array("class" => "fa fa-{$icon}"));
			echo '</i>';
		}
	}

	static function renderTag($tagName, $attributes) {
		echo '<' . $tagName;
		foreach ($attributes as $k => $v)
			if ($v !== null && ($k !== "class" || $v !== ""))
				echo ' ' . $k . '="' . htmlspecialchars($v) . '"';
		echo '>';
	}
}	$requestHandledByModule = false;
	$hr_out = '';
	if (is_callable('FormModule::parseRequest')) { list($m_out, $requestHandled) = call_user_func('FormModule::parseRequest', $requestInfo); $hr_out .= $m_out; $requestHandledByModule = $requestHandledByModule || $requestHandled; }
	$page = $requestInfo->{'page'};
	if (!$requestHandledByModule && !empty($urlArgs)) $page = null;
	if (!$page) {
		if (isSitemapUrl($requestInfo)) genSitemap();
		elseif (isSitemapXslUrl($requestInfo)) genSitemapXsl();
		if ($page404) $page = $page404;
		elseif ($pageMaint) $page = $pageMaint;
	} elseif ($pageMaint) $page = $pageMaint;
	$siteAuth = null;
	$__wbAuth = (is_array($page) && !empty($page['auth'])) ? $page['auth'] : $siteAuth;
	if ($__wbAuth) {
		$__wbUser = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : null;
		$__wbPass = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : null;
		if ($__wbUser === null && !empty($_SERVER['HTTP_AUTHORIZATION']) && stripos($_SERVER['HTTP_AUTHORIZATION'], 'basic ') === 0) {
			$__wbDecoded = base64_decode(substr($_SERVER['HTTP_AUTHORIZATION'], 6));
			if ($__wbDecoded !== false && strpos($__wbDecoded, ':') !== false) { list($__wbUser, $__wbPass) = explode(':', $__wbDecoded, 2); }
		}
		if ($__wbUser === null || !hash_equals((string)$__wbAuth['login'], (string)$__wbUser) || !password_verify((string)$__wbPass, (string)$__wbAuth['hash'])) {
			header('WWW-Authenticate: Basic realm="'.$__wbAuth['realm'].'"', true, 401);
			header('Cache-Control: no-store');
			echo 'Authentication required.';
			exit();
		}
	}
	if (!is_null($page)) {
		handleComments($page['id'], $siteInfo);
		if (isset($_POST["wb_form_id"])) handleForms($page['id'], $siteInfo);
	}
	ob_start();
	if ($page) {
		$fl = dirname(__FILE__).'/'.$page['file'];
		if (is_file($fl) && $pd->isValid()) {
			${'seoTitle'} = $requestInfo->{'title'};
			${'seoDescription'} = $requestInfo->{'description'};
			${'seoKeywords'} = $requestInfo->{'keywords'};
			${'seoImage'} = $requestInfo->{'image'};
			if (isset($_GET['wbPopupMode']) && $_GET['wbPopupMode'] == 1) { $wbPopupMode = true; }
			${'wbWhitelabel'} = !empty($siteState->{'whitelabel'});
			if (!$pd->load($siteState)) die('Data is corrupted');
			MenuElement::setMax($pd->getMaxMenuItems());
			ob_start();
			include $fl;
			$out = ob_get_clean();
			$out = function_exists('_spDefer_wrap_scripts') ? _spDefer_wrap_scripts($out) : $out;
			$ga_out = '';
			if ($lang && $langs) {
				replaceLangAlternates($siteInfo, $out, $langs, $page['id']);
			}
			if (is_file($ga_tpl = dirname(__FILE__).'/ga.php')) {
				ob_start(); include $ga_tpl; $ga_out = ob_get_clean();
			}
			$currUrl = getCurrUrl();
			$out = str_replace('<ga-code/>', $ga_out, $out);
			$out = str_replace('{{base_url}}', getBaseUrl(), $out);
			$out = str_replace('{{curr_url}}', $currUrl, $out);
			$out = str_replace('__wb_curr_url__', htmlspecialchars($currUrl), $out);
			$out = str_replace('{{hr_out}}', $hr_out, $out);
			$out = $pd->handle($out, false);
			header('Content-type: text/html; charset=utf-8', true, $page['type'] === 2 ? 404 : ($page['type'] === 3 ? 503 : 0) );
			echo $out;
		}
	} else {
		header("Content-type: text/html; charset=utf-8", true, 404);
		if (is_file(dirname(__FILE__).'/../../error_docs/not_found.html')) {
			include dirname(__FILE__).'/../../error_docs/not_found.html';
		} else if (is_file(dirname(__FILE__).'/404.html')) {
			include dirname(__FILE__).'/404.html';
		} else {
			echo "<!DOCTYPE html>\n";
			echo "<html>\n";
			echo "<head>\n";
			echo "<title>404 \SiteModule::__('Not found')</title>\n";
			echo "</head>\n";
			echo "<body>\n";
			echo "404 \SiteModule::__('Not found')\n";
			echo "</body>\n";
			echo "</html>";
		}
	}
	ob_end_flush();

?>