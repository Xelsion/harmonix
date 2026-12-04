<?php

namespace repositories;

use Exception;
use lib\App;
use lib\core\abstracts\ARepository;
use lib\core\ConnectionManager;
use lib\core\exceptions\SystemException;
use models\AccessRestrictionModel;
use models\entities\AccessRestriction;
use PDO;


/**
 * @inheritDoc
 *
 * @see ARepository
 * @author Markus Schröder <xelsion@gmail.com>
 * @version 1.0.0
 */
class AccessRestrictionRepository extends ARepository {

	/**
	 * @throws SystemException
	 */
	public function __construct() {
		$cm = App::getInstanceOf(ConnectionManager::class);
		$this->pdo = $cm->getConnection("mvc");
	}

	/**
	 * Return the AccessRestrictionModel with the given id or an empty AccessRestrictionModel if not found
	 *
	 * @param string $domain
	 * @param string|null $controller
	 * @param string|null $method
	 * @return mixed
	 * @throws SystemException
	 */
	public function get(string $domain, ?string $controller, ?string $method): AccessRestrictionModel {
		try {
			// @formatter:off
            $access_restriction = $this->pdo->Select()
                ->From("access_restrictions")
                ->Where([
					"domain" => $domain,
                    "controller" => $controller,
                    "method" => $method
				])
                ->prepareStatement()
                ->fetchMode(PDO::FETCH_CLASS, AccessRestrictionModel::class)
                ->execute()
                ->fetch()
            ;
	        // @formatter:on
			if( !$access_restriction ) {
				$access_restriction = new AccessRestrictionModel();
			}
			return $access_restriction;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns a AccessRestrictionModel that matches the given values as array
	 *
	 * @param int $id
	 * @return array
	 * @throws SystemException
	 */
	public function getAsArray(int $id): array {
		try {
			// @formatter:off
            $access_restriction = $this->pdo->Select()
	            ->From("access_restrictions")
                ->Where(["id" => $id])
                ->PrepareStatement()
                ->execute()
	            ->fetch()
            ;
	        // @formatter:on
			if( !$access_restriction ) {
				$access_restriction = array();
			}
			return $access_restriction;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns am array of all AccessRestrictionModels
	 *
	 * @return array
	 * @throws SystemException
	 */
	public function getAll(): array {
		try {
			// @formatter:off
            return $this->pdo->Select()
	            ->From("access_restrictions")
                ->prepareStatement()
                ->fetchMode(PDO::FETCH_CLASS, AccessRestrictionModel::class)
                ->execute()
                ->fetchAll()
            ;
	        // @formatter:on
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Search for AccessRestrictionModels that matches the given conditions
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
		return $this->findIn("access_restrictions", AccessRestrictionModel::class, $conditions, $order, $direction, $limit, $page);
	}

	/**
	 * Returns the total number of access restrictions
	 *
	 * @return int
	 * @throws SystemException
	 */
	public function getNumRows(): int {
		// @formatter:off
        $result = $this->pdo->Select("COUNT(DISTINCT *)")->As("num_count")
            ->From("access_restrictions")
            ->prepareStatement()
            ->execute()
            ->fetch()
        ;
	    // @formatter:on
		return (int)$result["num_count"];
	}

	/**
	 * Creates the given AccessRestrictionModel in the database
	 *
	 * @param AccessRestrictionModel $restriction
	 * @return void
	 * @throws SystemException
	 */
	public function createObject(AccessRestrictionModel $restriction): void {
		try {
			// @formatter:off
            $this->pdo->Insert("access_restrictions")
                ->Values([
					"domain" => $restriction->domain,
	                "controller" => $restriction->controller,
	                "method" => $restriction->method,
	                "restriction_type" => $restriction->restriction_type,
	                "role_id" => $restriction->role_id,
                ])
                ->prepareStatement()
                ->execute()
            ;
	        // @formatter:on
			$restriction->id = $this->pdo->lastInsertId();
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Updates the given AccessRestrictionModel in the database
	 *
	 * @param AccessRestrictionModel $restriction
	 * @return void
	 * @throws SystemException
	 */
	public function updateObject(AccessRestrictionModel $restriction): void {
		try {
			// @formatter:off
            $this->pdo->Update("access_restrictions")
                ->Values([
					"domain" => $restriction->domain,
	                "controller" => $restriction->controller,
	                "method" => $restriction->method,
	                "restriction_type" => $restriction->restriction_type,
	                "role_id" => $restriction->role_id,
                ])
                ->Where(["id" => $restriction->id])
                ->prepateStatement()
                ->execute()
            ;
	        // @formatter:on
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Deletes the given AccessPermission from the database
	 *
	 * @param AccessRestrictionModel $restriction
	 * @return void
	 * @throws SystemException
	 */
	public function deleteObject(AccessRestrictionModel $restriction): void {
		try {
			// @formatter:off
            $this->pdo->Delete()->From("access_restrictions")
                ->Where(["id" => $restriction->id])
                ->prepareStatement()
                ->execute()
            ;
	        // @formatter:on
			$restriction = new AccessRestriction();
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Deletes all AccessRestrictionModels from the database
	 *
	 * @return void
	 * @throws SystemException
	 */
	public function deleteAll(): void {
		// @formatter:off
        $this->pdo->Truncate("access_restrictions")
            ->prepareStatement()
            ->execute()
        ;
	    // @formatter:on
	}

}