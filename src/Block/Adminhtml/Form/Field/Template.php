<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Block\Adminhtml\Form\Field;

use Magento\Config\Model\Config\Source\Email\TemplateFactory;
use Magento\Framework\View\Element\Context;
use Magento\Framework\View\Element\Html\Select;

/**
 * Select field with the email templates.
 */
class Template extends Select
{
    /**
     * @param Context $context
     * @param TemplateFactory $templateFactory
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected TemplateFactory $templateFactory, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Sets the name of the field, which the table calls.
     *
     * @param string $value
     *
     * @return Template
     */
    public function setInputName(string $value): Template
    {
        return $this->setData('name', $value);
    }

    /**
     * Sets the ID of the field, which the table calls.
     *
     * @param string $value
     *
     * @return Template
     */
    public function setInputId(string $value): Template
    {
        return $this->setId($value);
    }

    /**
     * Adds the template of the module and the templates of the shop before the field is rendered.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        $templates = $this->templateFactory->create(['data' => ['path' => 'infrangible_contactreason/email/template']]);

        $this->setOptions($templates->toOptionArray());

        return parent::_toHtml();
    }
}
