<?php

namespace repositories;

use Exception;
use lib\App;
use lib\core\abstracts\ARepository;
use lib\core\ConnectionManager;
use lib\core\exceptions\SystemException;
use models\AccessPermissionModel;
use models\entities\AccessPermission;
use models\entities\Actor;
use PDO;

/**
 * @inheritDoc
 *
 * @see ARepository
 * @author Markus Schröder <xelsion@gmail.com>
 * @version 1.0.0
 */
class AccessPermissionRepository extends ARepository {

	/**
	 * @throws SystemException
	 */
	public function __construct() {
		$cm = App::getInstanceOf(ConnectionManager::class);
		$this->pdo = $cm->getConnection("mvc");
	}

	/**
	 * Return the AccessPermissionModel with the given id or an empty AccessPermissionModel if not found
	 *
	 * @param int $actor_id
	 * @param int $role_id
	 * @param string $domain
	 * @param string|null $controller
	 * @param string|null $method
	 * @return AccessPermissionModel
	 * @throws SystemException
	 */
	public function get(int $actor_id, int $role_id, string $domain, ?string $controller, ?string $method): AccessPermissionModel {
		try {
			// @formatter:off
            $access_permission = $this->pdo->Select()
                ->From("access_permission")
                ->Where([
					"actor_id" => $actor_id,
                    "role_id" => $role_id,
                    "domain" => $domain,
                    "controller" => $controller,
                    "method" => $method
				])
                ->prepareStatement()
                ->fetchMode(PDO::FETCH_CLASS, AccessPermissionModel::class)
                ->execute()
                ->fetch()
            ;
	        // @formatter:on
			if( !$access_permission ) {
				$access_permission = new AccessPermissionModel();
			}
			return $access_permission;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns a AccessPermission that matches the given values as an array
	 *
	 * @param int $actor_id
	 * @param int $role_id
	 * @param string $domain
	 * @param string|null $controller
	 * @param string|null $method
	 * @return array
	 * @throws SystemException
	 */
	public function getAsArray(int $actor_id, int $role_id, string $domain, ?string $controller, ?string $method): array {
		try {
			// @formatter:off
			$access_permission = $this->pdo->Select()
				->From("access_permission")
				->Where([
					"actor_id" => $actor_id,
					"role_id" => $role_id,
					"domain" => $domain,
					"controller" => $controller,
					"method" => $method
				])
				->prepareStatement()
				->execute()
				->fetch()
			;
			// @formatter:on
			if( !$access_permission ) {
				$access_permission = array();
			}
			return $access_permission;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns am array of all AccessPermissionModels
	 *
	 * @return array
	 * @throws SystemException
	 */
	public function getAll(): array {
		try {
			// @formatter:off
			return $this->pdo->Select()
				->From("access_permissions")
				->fetchMode(PDO::FETCH_CLASS, AccessPermissionModel::class)
				->execute()
				->fetchAll()
			;
			// @formatter:on
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns all AccessPermission for the given $actor
	 *
	 * @param Actor $actor
	 * @return array
	 * @throws SystemException
	 */
	public function getAccessPermissionFor(Actor $actor): array {
		try {
			// @formatter:off
			return $this->pdo->Select()
				->From("access_permissions")
				->Where(["actor_id" => $actor->id])
				->prepareStatement()
				->fetchMode(PDO::FETCH_CLASS, AccessPermissionModel::class)
				->execute()
				->fetchAll()
			;
			// @formatter:on
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Delete all AccessPermission for the given $actor
	 *
	 * @param Actor $actor
	 * @return void
	 * @throws SystemException
	 */
	public function deleteAccessPermissionFor(Actor $actor): void {
		try {
			// @formatter:off
			$this->pdo->Delete()->From("access_permissions")
				->Where(["actor_id" => $actor->id])
				->prepareStatement()
				->execute()
			;
			// @formatter:on
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Search for AccessPermissions that matches the given conditions
	 *
	 * @param array $conditions
	 * @param string|null $order
	 * @param string|null $direction
	 * @param int $limit
	 * @param int $page
	 * @return array
	 * @throws SystemException
	 */
	public function find(array $conditions = array(), ?string $order = "", ?string $direction = "asc", int $limit = 0, int $page = 1): array {
		return $this->findIn("access_permissions", AccessPermissionModel::class, $conditions, $order, $direction, $limit, $page);
	}

	/**
	 * Returns the total number of access permissions
	 *
	 * @return int
	 * @throws SystemException
	 */
	public function getNumRows(): int {
		// @formatter:off
		$result = $this->pdo->Select("COUNT(DISTINCT *)")->As("num_count")
			->From("access_permissions")
			->prepareStatement()
			->execute()
			->fetch()
		;
		// @formatter:on
		return (int)$result["num_count"];
	}

	/**
	 * Creates the given AccessPermission in the database
	 *
	 * @param AccessPermission $permission
	 * @return void
	 * @throws SystemException
	 */
	public function createObject(AccessPermission $permission): void {
		try {
			// @formatter:off
			$this->pdo->Insert("access_permissions")
				->Values([
					"actor_id" => $permission->actor_id,
					"role_id" => $permission->role_id,
					"domain" => $permission->domain,
					"controller" => $permission->controller,
					"method" => $permission->method,
				])
				->prepareStatement()
				->execute()
			;
			// @formatter:on
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Updates the given AccessPermission in the database
	 *
	 * @param AccessPermission $permission
	 * @return void
	 */
	public function updateObject(AccessPermission $permission): void {
		// no updating required
	}

	/**
	 * Deletes the given AccessPermission from the database
	 *
	 * @param AccessPermission $permission
	 * @return void
	 * @throws SystemException
	 */
	public function deleteObject(AccessPermission $permission): void {
		try {
			// @formatter:off
			$this->pdo->Delete()->From("access_permissions")
				->Where([
					"actor_id" => $permission->actor_id,
					"role_id" => $permission->role_id,
					"domain" => $permission->domain,
					"controller" => $permission->controller,
					"method" => $permission->method
				])
				->prepareStatement()
				->execute()
			;
			// @formatter:on
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

}