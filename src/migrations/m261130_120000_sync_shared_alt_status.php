<?php

namespace szenario\craftaltpilot\migrations;

use craft\base\Field;
use craft\db\Migration;
use craft\db\Query;
use craft\db\Table;
use szenario\craftaltpilot\behaviors\AltPilotMetadata;
use szenario\craftaltpilot\services\assets\DatabaseService;
use yii\db\Expression;

/**
 * Repair statuses of sites that share one alt value (same alt translation key).
 *
 * Craft copies a saved alt to every site with the same translation key, but
 * older versions only updated the metadata row of the saved site; the others
 * kept MISSING although they have the alt. Each group of rows sharing asset,
 * translation key and alt text takes the status of its most recently updated
 * non-MISSING row (MANUAL if there is none). Rows without alt become MISSING.
 */
class m261130_120000_sync_shared_alt_status extends Migration
{
    public function safeUp(): bool
    {
        if (!$this->db->tableExists(DatabaseService::TABLE_NAME)) {
            return true;
        }

        $methods = (new Query())
            ->select(['altTranslationMethod', 'id'])
            ->from(Table::VOLUMES)
            ->indexBy('id')
            ->column($this->db);

        $sites = (new Query())
            ->select(['id', 'language', 'groupId'])
            ->from(Table::SITES)
            ->indexBy('id')
            ->all($this->db);

        $rows = (new Query())
            ->select([
                'metadata.id',
                'metadata.assetId',
                'metadata.siteId',
                'metadata.status',
                'metadata.dateUpdated',
                'assets.volumeId',
                'assets_sites.alt',
            ])
            ->from(['metadata' => DatabaseService::TABLE_NAME])
            ->innerJoin(['assets' => Table::ASSETS], '[[assets.id]] = [[metadata.assetId]]')
            ->innerJoin(['assets_sites' => Table::ASSETS_SITES], [
                'and',
                '[[assets_sites.assetId]] = [[metadata.assetId]]',
                '[[assets_sites.siteId]] = [[metadata.siteId]]',
            ])
            ->orderBy(['metadata.dateUpdated' => SORT_DESC, 'metadata.id' => SORT_DESC])
            ->all($this->db);

        $groups = [];
        foreach ($rows as $row) {
            $alt = trim((string) $row['alt']);
            $site = $sites[$row['siteId']] ?? null;

            if ($alt === '' || $site === null) {
                if ((int) $row['status'] !== AltPilotMetadata::STATUS_MISSING) {
                    $this->setStatus([(int) $row['id']], AltPilotMetadata::STATUS_MISSING);
                }
                continue;
            }

            $key = $this->translationKey((string) ($methods[$row['volumeId']] ?? ''), $site);
            $groups[$row['assetId'] . "\0" . $key . "\0" . $alt][] = $row;
        }

        foreach ($groups as $groupRows) {
            // Rows are sorted newest first, so the first non-MISSING one is the latest save.
            $status = AltPilotMetadata::STATUS_MANUAL;
            foreach ($groupRows as $row) {
                if ((int) $row['status'] !== AltPilotMetadata::STATUS_MISSING) {
                    $status = (int) $row['status'];
                    break;
                }
            }

            $staleIds = [];
            foreach ($groupRows as $row) {
                if ((int) $row['status'] !== $status) {
                    $staleIds[] = (int) $row['id'];
                }
            }
            $this->setStatus($staleIds, $status);
        }

        return true;
    }

    public function safeDown(): bool
    {
        // Data repair only; the previous statuses were wrong.
        return true;
    }

    /**
     * Mirrors ElementHelper::translationKey() at volume level.
     * ponytail: custom key formats need the element to render, so those sites
     * each stay their own group (MISSING rows with alt still become MANUAL).
     *
     * @param array<string, mixed> $site
     */
    private function translationKey(string $method, array $site): string
    {
        return match ($method) {
            Field::TRANSLATION_METHOD_NONE => '',
            Field::TRANSLATION_METHOD_LANGUAGE => 'lang:' . $site['language'],
            Field::TRANSLATION_METHOD_SITE_GROUP => 'group:' . $site['groupId'],
            default => 'site:' . $site['id'],
        };
    }

    /**
     * @param int[] $ids
     */
    private function setStatus(array $ids, int $status): void
    {
        if ($ids === []) {
            return;
        }

        $this->update(
            DatabaseService::TABLE_NAME,
            ['status' => $status, 'dateUpdated' => new Expression('NOW()')],
            ['id' => $ids]
        );
    }
}
