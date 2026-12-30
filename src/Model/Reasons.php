<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Model;

use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;

/**
 * Reads the reasons of the store view from the configuration.
 */
class Reasons
{
    /** Template that is used if a reason has none, for example because it was deleted from the setting. */
    public const DEFAULT_TEMPLATE = 'infrangible_contactreason_email_template';

    private const CONFIG_PATH_REASONS = 'infrangible_contactreason/general/reasons';

    private const CONFIG_PATH_REQUIRED = 'infrangible_contactreason/general/required';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     * @param Json $json
     */
    public function __construct(
        protected Stores $storeHelper,
        protected Variables $variables,
        protected Json $json
    ) {
    }

    /**
     * Returns the reasons in the order of the configuration.
     *
     * @return Reason[]
     */
    public function getList(): array
    {
        $value = $this->storeHelper->getStoreConfig(self::CONFIG_PATH_REASONS);
        $setting = $this->variables->stringValueOrDefault($value);
        $rows = $setting === '' ? null : $this->json->decode($setting);
        $reasons = [];

        foreach (is_array($rows) ? $rows : [] as $id => $row) {
            $label = is_array($row) ? $this->getValue($row, 'label') : '';

            if (is_array($row) && $label !== '') {
                $reasons[] = new Reason(
                    (string) $id,
                    $label,
                    $this->getValue($row, 'recipients'),
                    $this->getValue($row, 'template') ?: self::DEFAULT_TEMPLATE
                );
            }
        }

        return $reasons;
    }

    /**
     * Returns the reason with the given ID, or null if there is none in the store view.
     *
     * @param string $id
     *
     * @return Reason|null
     */
    public function find(string $id): ?Reason
    {
        foreach ($this->getList() as $reason) {
            if ($reason->id === $id) {
                return $reason;
            }
        }

        return null;
    }

    /**
     * Checks whether customers have to select a reason. Without any reasons they cannot.
     *
     * @return bool
     */
    public function isRequired(): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH_REQUIRED) && $this->getList() !== [];
    }

    /**
     * Returns the trimmed value of a column.
     *
     * @param array $row
     * @phpstan-param array<string, mixed> $row
     * @param string $column
     *
     * @return string
     */
    private function getValue(array $row, string $column): string
    {
        return trim($this->variables->stringValueOrDefault($row[ $column ] ?? null));
    }
}
