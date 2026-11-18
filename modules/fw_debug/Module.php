<?php

namespace modules\fw_debug;

use lib\App;
use lib\core\abstracts\AModule;
use lib\core\classes\Template;
use lib\core\classes\TemplateData;
use lib\core\enums\Subdomain;
use lib\core\exceptions\SystemException;

class Module extends AModule {

	private bool $debugging = false;

	/**
	 * @return void
	 */
	public function boot(): void {
		$env = App::$config->getSectionValue('system', 'environment');
		$this->debugging = (bool)App::$config->getSectionValue($env, 'debug');
	}

	/**
	 * @return string[]
	 */
	public function allowedSubDomains(): array {
		return [Subdomain::ANY];
	}

	/**
	 * @param array $route
	 * @return void
	 */
	public function onAfterRouting(array $route): void {
		if( $this->debugging ) {
			TemplateData::set('fw_debug_controller', $route["controller"]);
			TemplateData::set('fw_debug_controller_method', $route["method"]);
		}
	}

	/**
	 * @param Template $template
	 * @return void
	 * @throws SystemException
	 */
	public function onBeforeResponse(?Template $template): void {
		if( $this->debugging && $template !== null ) {
			TemplateData::set('fw_debug_messages', App::$storage->get("debug"));
			TemplateData::set('fw_debug_actor', App::$curr_actor->first_name . ' ' . App::$curr_actor->last_name);
			TemplateData::set('fw_debug_actor_role', App::$curr_actor_role->name);
			TemplateData::set('fw_debug_sql_entries', App::$analyser->getEntries());
			$debug_template = new Template(__DIR__ . '/templates/fw_debug.html');
			TemplateData::addTemplateToHook('body_bottom', $debug_template);
		}
	}


}