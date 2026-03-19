<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Mail\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Types;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

/**
 * @psalm-api
 */
class Version5400Date20260320000000 extends SimpleMigrationStep {
	/**
	 * @param IOutput $output
	 * @param Closure(): ISchemaWrapper $schemaClosure
	 * @param array $options
	 * @return ISchemaWrapper|null
	 */
	#[\Override]
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		$schema = $schemaClosure();

		$table = $schema->getTable('mail_provisionings');

		// define scope with either provisioning_groups or provisioning_domain (other column must be NULL)
		$table->addColumn('scope_type', Types::STRING, [
			'notnull' => true,
			'length' => 20,
			'default' => 'by-domain',
		]);
		$table->addColumn('provisioning_groups', Types::TEXT, [
			'notnull' => true,
			'default' => '[]',
		]);

		// remove UNIQUE index on provisioning_domain column
		$indexName = 'mail_provsng_dm_idx';
		if ($table->hasIndex($indexName)) {
			$table->dropIndex($indexName);
		}

		return $schema;
	}
}
