<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Plugin\Contact\Model;

use FeWeDev\Base\Variables;
use Infrangible\ContactReason\Model\Mail;
use Infrangible\ContactReason\Model\Reasons;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

/**
 * Sends the message to the recipients of the reason instead of the general recipient.
 */
class MailInterface
{
    /**
     * @param Reasons $reasons
     * @param Mail $mail
     * @param Variables $variables
     */
    public function __construct(
        protected Reasons $reasons,
        protected Mail $mail,
        protected Variables $variables
    ) {
    }

    /**
     * Sends the message of the contact form.
     *
     * Magento shows the message of the exception above the form, which keeps the entered values.
     *
     * @param \Magento\Contact\Model\MailInterface $subject
     * @param callable $proceed
     * @param string $replyTo
     * @param array $variables
     * @phpstan-param array<string, mixed> $variables
     *
     * @return void
     * @throws LocalizedException
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundSend(
        \Magento\Contact\Model\MailInterface $subject,
        callable $proceed,
        $replyTo,
        array $variables
    ): void {
        $data = $variables[ 'data' ] ?? null;

        if (! $data instanceof DataObject) {
            $proceed($replyTo, $variables);

            return;
        }

        $value = $data->getData('reason_id');
        $reasonId = is_scalar($value) ? $this->variables->stringValueOrDefault($value) : '';
        $reason = $reasonId === '' ? null : $this->reasons->find($reasonId);

        if ($reason !== null) {
            $this->mail->send($reason, $replyTo, $data);

            return;
        }

        if ($this->reasons->isRequired()) {
            throw new LocalizedException(__('Please select a reason.'));
        }

        $proceed($replyTo, $variables);
    }
}
