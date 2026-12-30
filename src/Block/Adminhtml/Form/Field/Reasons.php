<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\Block\Adminhtml\Form\Field;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Block;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

/**
 * Table of the configuration with the reasons, their recipients and their email templates.
 */
class Reasons extends AbstractFieldArray
{
    /** @var Template|null */
    private ?Template $renderer = null;

    /**
     * @param Context $context
     * @param Block $blockHelper
     * @param Variables $variables
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Block $blockHelper,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _prepareToRender(): void
    {
        $this->addColumn('label', ['label' => __('Reason'), 'style' => 'width:130px;']);
        $this->addColumn('recipients', ['label' => __('Recipients'), 'style' => 'width:230px;']);
        $this->addColumn('template', ['label' => __('Email Template'), 'renderer' => $this->getRenderer()]);

        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add')->render();
    }

    /**
     * Selects the email template of the row in the select field.
     *
     * @param DataObject $row
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _prepareArrayRow(DataObject $row): void
    {
        $hash = $this->getRenderer()->calcOptionHash($this->variables->stringValueOrDefault($row->getData('template')));

        $row->setData('option_extra_attrs', ['option_' . $hash => 'selected="selected"']);
    }

    /**
     * Returns the block that renders the select field with the email templates.
     *
     * @return Template
     * @throws LocalizedException
     */
    private function getRenderer(): Template
    {
        if ($this->renderer === null) {
            $renderer = $this->blockHelper->createChildBlock(
                $this,
                Template::class,
                ['is_render_to_js_template' => true, 'extra_params' => 'style="width:180px;"']
            );

            if (! $renderer instanceof Template) {
                throw new LocalizedException(__('Could not create the select field.'));
            }

            $this->renderer = $renderer;
        }

        return $this->renderer;
    }
}
