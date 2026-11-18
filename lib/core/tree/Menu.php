<?php

namespace lib\core\tree;

use lib\core\Router;

/**
 * The Menu class extends TreeWalker
 * Represents a tree structured Menu
 *
 * @author Markus Schröder <xelsion@gmail.com>
 * @version 1.0.0;
 */
class Menu extends TreeWalker {

	public readonly Router $router;

	public function __construct(Router $router) {
		parent::__construct();
		$this->router = $router;
	}

	/**
	 * Adds a MenuItem the tree structure
	 *
	 * @param MenuItem $item
	 */
	public function addMenuItem(MenuItem $item): void {
		$this->addNode($item);
	}

	/**
	 * @return array
	 */
	public function getMenuItems(): array {
		return $this->nodes;
	}

	/**
	 * Created a new MenuItem and adds it to the
	 * tree structure
	 *
	 * @param int $id
	 * @param int|null $child_of
	 * @param string $name
	 * @param string $target
	 */
	public function createMenuItem(int $id, ?int $child_of, string $name, string $target): void {
		$item = new MenuItem($id, $child_of, $name, $target);
		$this->addMenuItem($item);
	}

}
