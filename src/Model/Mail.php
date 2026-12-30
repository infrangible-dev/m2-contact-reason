<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Model;

use Infrangible\Core\Helper\Stores;
use Magento\Contact\Model\ConfigInterface;
use Magento\Framework\App\Area;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\MailException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;

/**
 * Sends the message of the contact form to the recipients of its reason.
 */
class Mail
{
    /**
     * @param ConfigInterface $contactConfig
     * @param TransportBuilder $transportBuilder
     * @param StateInterface $inlineTranslation
     * @param Stores $storeHelper
     */
    public function __construct(
        protected ConfigInterface $contactConfig,
        protected TransportBuilder $transportBuilder,
        protected StateInterface $inlineTranslation,
        protected Stores $storeHelper
    ) {
    }

    /**
     * Sends the email. The template gets the name of the reason as "data.reason".
     *
     * @param Reason $reason
     * @param string $replyTo
     * @param DataObject $data
     *
     * @return void
     * @throws LocalizedException
     * @throws MailException
     */
    public function send(Reason $reason, string $replyTo, DataObject $data): void
    {
        $data->setData('reason', $reason->label);

        $name = $data->getData('name');

        $this->inlineTranslation->suspend();

        try {
            $this->transportBuilder->setTemplateIdentifier($reason->templateId);
            $this->transportBuilder->setTemplateOptions(
                ['area' => Area::AREA_FRONTEND, 'store' => $this->storeHelper->getStore()->getId()]
            );
            $this->transportBuilder->setTemplateVars(['data' => $data]);
            $this->transportBuilder->setFromByScope($this->contactConfig->emailSender());
            $this->transportBuilder->addTo($reason->getRecipients() ?: [$this->contactConfig->emailRecipient()]);
            $this->transportBuilder->setReplyTo($replyTo, is_string($name) && $name !== '' ? $name : null);
            $this->transportBuilder->getTransport()->sendMessage();
        } finally {
            $this->inlineTranslation->resume();
        }
    }
}
