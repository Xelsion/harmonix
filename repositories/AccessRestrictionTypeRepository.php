<?php

namespace repositories;

use Exception;
use lib\App;
use lib\core\abstracts\ARepository;
use lib\core\ConnectionManager;
use lib\core\exceptions\SystemException;
use models\AccessRestrictionTypeModel;
use PDO;

/**
 * @inheritDoc
 *
 * @see ARepository
 * @author Markus Schröder <xelsion@gmail.com>
 * @version 1.0.0
 */
class AccessRestrictionTypeRepository extends ARepository {

	/**
	 * @throws SystemException
	 */
	public function __construct() {
		$cm = App::getInstanceOf(ConnectionManager::class);
		$this->pdo = $cm->getConnection("mvc");
	}

	/**
	 * Return the AccessRestrictionTypeModel with the given id or an empty AccessRestrictionTypeModel if not found
	 *
	 * @param int $id
	 * @return AccessRestrictionTypeModel
	 * @throws SystemException
	 */
	public function get(int $id): AccessRestrictionTypeModel {
		try {
			// @formatter:off
            $restriction_type = $this->pdo->Select()
                ->From("access_restriction_types")
                ->Where(["id" => $id])
                ->prepareStatement()
                ->fetchMode(PDO::FETCH_CLASS, AccessRestrictionTypeModel::class)
                ->execute()
                ->fetch()
            ;
	        // @formatter:on
			if( !$restriction_type ) {
				$restriction_type = new AccessRestrictionTypeModel();
			}
			return $restriction_type;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns a AccessRestrictionTypeModel that matches the given values as array
	 *
	 * @param int $id
	 * @return array
	 * @throws SystemException
	 */
	public function getAsArray(int $id): array {
		try {
			// @formatter:off
            $restriction_type = $this->pdo->Select()
                ->From("access_restriction_types")
                ->Where(["id" => $id])
                ->prepareStatement()
                ->execute()
                ->fetch()
            ;
	        // @formatter:on
			if( !$restriction_type ) {
				$restriction_type = array();
			}
			return $restriction_type;
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Returns am array of all AccessRestrictionTypeModels
	 *
	 * @return array
	 * @throws SystemException
	 */
	public function getAll(): array {
		try {
			// @formatter:off
            return $this->pdo->Select()
                ->From("access_restriction_types")
                ->prepareStatement()
                ->fetchMode(PDO::FETCH_CLASS, AccessRestrictionTypeModel::class)
                ->execute()
                ->fetchAll()
            ;
	        // @formatter:on
		} catch( Exception $e ) {
			throw new SystemException($e->getFile(), $e->getLine(), $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Search for AccessRestrictionTypeModel that matches the given conditions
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
		return $this->findIn("access_restriction_types", AccessRestrictionTypeModel::class, $conditions, $order, $direction, $limit, $page);
	}

	/**
	 * Returns the total number of access restrictions types
	 *
	 * @return int
	 * @throws SystemException
	 */
	public function getNumRows(): int {
		// @formatter:off
        $result = $this->pdo->Select("COUNT(DISTINCT id)")->As("num_count")
            ->From("access_restriction_types")
            ->prepareStatement()
            ->execute()
            ->fetch()
        ;
	    // @formatter:on
		return (int)$result["num_count"];
	}


	/**
	 * Creates the given AccessRestrictionTypeModel in the database
	 *
	 * @param AccessRestrictionTypeModel $restriction_type
	 * @return void
	 * @throws SystemException
	 */
	public function createObject(AccessRestrictionTypeModel $restriction_type): void {
		try {
			// @formatter:off
            $this->pdo->Insert("access_restriction_types")
                ->Values([
					"name" => $restriction_type->name,
	                "include_siblings" => $restriction_type->include_siblings,
	                "include_children" => $restriction_type->include_children,
	                "include_descendants" => $restriction_type->include_descendants,
                ])
                ->prepareStatement()
                ->execute()
            ;
	        // @formatter:on
			$restriction_type->id = $this->pdo->lastInsertId();
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Updates the given AccessRestrictionTypeModel in the database
	 *
	 * @param AccessRestrictionTypeModel $restriction_type
	 * @return void
	 * @throws SystemException
	 */
	public function updateObject(AccessRestrictionTypeModel $restriction_type): void {
		try {
			// @formatter:off
            $this->pdo->Update("access_restriction_types")
                ->Values([
					"name" => $restriction_type->name,
	                "include_siblings" => $restriction_type->include_siblings,
	                "include_children" => $restriction_type->include_children,
	                "include_descendants" => $restriction_type->include_descendants,
                ])
                ->Where(["id" => $restriction_type->id])
                ->prepareStatement()
                ->execute()
            ;
	        // @formatter:on
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

	/**
	 * Deletes the given AccessRestrictionTypeModel from the database
	 *
	 * @param AccessRestrictionTypeModel $restriction_type
	 * @return void
	 * @throws SystemException
	 */
	public function deleteObject(AccessRestrictionTypeModel $restriction_type): void {
		try {
			// @formatter:off
            $this->pdo->Delete()->From("access_restriction_types")
                ->Where(["id" => $restriction_type->id])
                ->prepareStatement()
                ->execute()
            ;
	        // @formatter:on
		} catch( Exception $e ) {
			throw new SystemException(__FILE__, __LINE__, $e->getMessage(), $e->getCode(), $e->getPrevious());
		}
	}

}