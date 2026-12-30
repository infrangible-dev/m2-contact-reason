<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Model;

/**
 * Reason that customers can select in the contact form.
 */
class Reason
{
    /**
     * @param string $id
     * @param string $label
     * @param string $recipients
     * @param string $templateId
     */
    public function __construct(
        public readonly string $id,
        public readonly string $label,
        public readonly string $recipients,
        public readonly string $templateId
    ) {
    }

    /**
     * Returns the email addresses, which are separated with commas.
     *
     * @return string[]
     */
    public function getRecipients(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->recipients))));
    }
}
