<?php /** @noinspection PhpDeprecationInspection Only this helper keeps the entered values after an error. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContactReason\ViewModel;

use Infrangible\ContactReason\Model\Reason;
use Infrangible\ContactReason\Model\Reasons as ReasonList;
use Magento\Contact\Helper\Data;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Provides the reasons for the contact form.
 */
class Reasons implements ArgumentInterface
{
    /**
     * @param ReasonList $reasonList
     * @param Data $contactHelper
     */
    public function __construct(protected ReasonList $reasonList, protected Data $contactHelper)
    {
    }

    /**
     * Returns the reasons of the store view.
     *
     * @return Reason[]
     */
    public function getReasons(): array
    {
        return $this->reasonList->getList();
    }

    /**
     * Checks whether customers have to select a reason.
     *
     * @return bool
     */
    public function isRequired(): bool
    {
        return $this->reasonList->isRequired();
    }

    /**
     * Checks whether the reason was selected before the form was shown again because of an error.
     *
     * @param Reason $reason
     *
     * @return bool
     */
    public function isSelected(Reason $reason): bool
    {
        return $this->contactHelper->getPostValue('reason_id') === $reason->id;
    }
}
