<?php

namespace lib\helper;

use Exception;
use lib\App;
use lib\core\exceptions\SystemException;
use lib\core\tree\Menu;
use lib\core\tree\RoleTree;
use models\ActorRoleModel;
use Throwable;

readonly class HtmlHelper {

	/**
	 * @param ActorRoleModel $curr_role
	 * @param int $selected
	 * @param string $output
	 *
	 * @return void
	 *
	 * @throws SystemException
	 */
	public static function getRoleOptions(ActorRoleModel $curr_role, int $selected, string &$output): void {
		$output .= '<option value="' . $curr_role->id . '"' . (($curr_role->id === $selected) ? ' selected="selected"' : '') . '>' . escaped_string($curr_role->name) . '</option>';
		$children = $curr_role->getChildren();
		foreach( $children as $child ) {
			static::getRoleOptions($child, $selected, $output);
		}
	}

	/**
	 * @param int $curr_page
	 * @param int $num_entries
	 * @param int $limit
	 * @param string $output
	 *
	 * @return void
	 */
	public static function getPagination(int $curr_page, int $num_entries, int $limit, string &$output): void {
		$num_pages = ceil($num_entries / $limit);
		if( (int)$num_pages === 1 ) {
			return;
		}

		$output = '<ul class="pagination">';

		// back to page 1
		if( $curr_page > 10 ) {
			$output .= '<li><button type="submit" name="page" value="1" class="button button-default">&lt;&lt;</button></li>';
		}

		// 100 page back
		if( $curr_page > 100 ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page - 100) . '" class="button button-default">-100</button></li>';
		}

		// 50 page back
		if( $curr_page > 50 ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page - 50) . '" class="button button-default">-50</button></li>';
		}


		// 10 page back
		if( $curr_page > 10 ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page - 10) . '" class="button button-default">-10</button></li>';
		}

		// 1 page back
		if( $curr_page > 1 ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page - 1) . '" class="button button-default">&lt;</button></li>';
		}

		// direct page numbers
		$num_buttons = ($num_pages <= 10) ? (int)$num_pages : 9;
		$start_button = ($curr_page <= 5) ? 1 : $curr_page - 4;
		$end_button = ($start_button + $num_buttons > $num_pages) ? $num_pages : $start_button + $num_buttons;
		for( $i = $start_button; $i <= $end_button; $i++ ) {
			$class = ($i === $curr_page) ? 'button-positiv' : 'button-default';
			$output .= '<li><button type="submit" name="page" value="' . $i . '" class="button ' . $class . '">' . $i . '</button></li>';
		}

		// 1 page forward
		if( $curr_page < $num_pages ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page + 1) . '" class="button button-default">&gt;</button></li>';
		}

		// 10 page forward
		if( $curr_page + 10 < $num_pages ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page + 10) . '" class="button button-default">+10</button></li>';
		}

		// 50 page forward
		if( $curr_page + 50 < $num_pages ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page + 50) . '" class="button button-default">+50</button></li>';
		}

		// 100 page forward
		if( $curr_page + 100 < $num_pages ) {
			$output .= '<li><button type="submit" name="page" value="' . ($curr_page + 100) . '" class="button button-default">+100</button></li>';
		}

		// to the last page
		if( $num_pages > 10 ) {
			$output .= '<li><button type="submit" name="page" value="' . $num_pages . '" class="button button-default">&gt;&gt;</button></li>';
		}

		$output .= '</ul>';
	}

	/**
	 * Creates a new session token and returns it as a hidden input field
	 *
	 * @return string
	 */
	public static function generateFormToken(): string {
		try {
			if( !isset($_SESSION["csrf_token"]) ) {
				$token = bin2hex(random_bytes(32));
				$_SESSION["csrf_token"] = $token;
			} else {
				$token = $_SESSION["csrf_token"];
			}
			return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '" />';
		} catch( Exception ) {
			return "";
		}
	}

	/**
	 * Deletes the current session token
	 *
	 * @return void
	 */
	public static function deleteFormToken(): void {
		if( isset($_SESSION["csrf_token"]) ) {
			unset($_SESSION["csrf_token"]);
		}
	}

	/**
	 * Validates the given token against the current session token
	 *
	 * @param string $token
	 * @return bool
	 */
	public static function validateFormToken(string $token): bool {
		return (isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], trim($token)));
	}

	/**
	 * Returns the html input field for the given field name and value
	 * @param string $field_name
	 * @param mixed $value
	 * @param array $value_set
	 * @return string
	 */
	public static function getUserInputFor(string $field_name, mixed $value, array $value_set = []): string {
		$field = "";
		if( !empty($value_set) ) {
			$field .= '<select name="' . $field_name . '">';
			foreach( $value_set as $v ) {
				$field .= '<option value="' . $v . '"' . (($value === $v) ? ' selected="selected"' : '') . '>' . $v . '</option>';
			}
			$field .= '</select>';
		} else if( is_bool($value) ) {
			$field .= '<select name="' . $field_name . '">';
			$field .= '<option value="true"' . (($value === true) ? ' selected="selected"' : '') . '>true</option>';
			$field .= '<option value="false"' . (($value === false) ? ' selected="selected"' : '') . '>false</option>';
			$field .= '</select>';
		} else {
			$field .= '<input type="text" name="' . $field_name . '" value="' . $value . '" />';
		}
		return $field;
	}

	/**
	 * @param int|null $parent_id
	 * @param $html
	 * @param Menu $menu
	 * @return void
	 * @throws SystemException
	 */
	public static function buildMenuHtml(?int $parent_id, &$html, Menu $menu): void {
		try {
			$children = $menu->getChildrenOf($parent_id);
			if( !empty($children) ) {
				$html .= '<ul>';
				foreach( $children as $child ) {
					$route = $menu->router->getRouteFor($child->target);
					if( isset($route["controller"], $route["method"]) && App::$auth->hasAccessTo($route["controller"], $route["method"]) ) {
						$has_children = $menu->hasChildren($child->id);
						$class = ($has_children) ? "has-children" : "";
						$html .= '<li class="' . $class . '">';
						$html .= $child->getLink();
						if( $has_children ) {
							self::buildMenuHtml($child->id, $html, $menu);
						}
						$html .= '</li>';
					}
				}
				$html .= '</ul>';
			}
		} catch( Throwable $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * @param int|null $parent_id
	 * @param string $html
	 * @param RoleTree $role_tree
	 * @return void
	 * @throws SystemException
	 */
	public static function buildRoleHtml(?int $parent_id, string &$html, RoleTree $role_tree): void {
		try {
			$children = $role_tree->getChildrenOf($parent_id);
			if( !empty($children) ) {
				$html .= '<ul>';
				foreach( $children as $child ) {
					$has_children = $role_tree->hasChildren($child->id);
					$class = ($has_children) ? "contains-children" : "";
					$html .= '<li class="' . $class . '">';
					$html .= $child->name;
					if( $has_children ) {
						self::buildRoleHtml($child->id, $html, $role_tree);
					}
					$html .= '</li>';
				}
				$html .= '</ul>';
			}
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

}
