<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Model\Config\Backend;

use Infrangible\ContactReason\Model\Reason;
use Magento\Config\Model\Config\Backend\Serialized\ArraySerialized;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Validator\EmailAddress;
use Magento\Framework\Validator\ValidateException;
use Magento\Framework\Validator\ValidatorChain;

/**
 * Checks the reasons before they are saved, so that no message of a customer gets lost.
 */
class Reasons extends ArraySerialized
{
    /**
     * Checks the names and the email addresses of all rows.
     *
     * @return Reasons
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function beforeSave(): Reasons
    {
        $rows = $this->getData('value');

        foreach (is_array($rows) ? $rows : [] as $row) {
            if (is_array($row)) {
                $this->checkRow($row);
            }
        }

        parent::beforeSave();

        return $this;
    }

    /**
     * Checks one row.
     *
     * @param array $row
     * @phpstan-param array<string, mixed> $row
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     */
    private function checkRow(array $row): void
    {
        $label = $row[ 'label' ] ?? null;

        if (! is_string($label) || trim($label) === '') {
            throw new LocalizedException(__('Please enter a name for every reason.'));
        }

        $recipients = $row[ 'recipients' ] ?? null;
        $reason = new Reason('', trim($label), is_string($recipients) ? $recipients : '', '');

        foreach ($reason->getRecipients() as $recipient) {
            if (! ValidatorChain::is($recipient, EmailAddress::class)) {
                throw new LocalizedException(
                    __('The reason "%1" has an invalid email address: %2', $reason->label, $recipient)
                );
            }
        }
    }
}
