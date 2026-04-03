<?php

namespace Sixgweb\ConditionsTailor\Classes;

use Sixgweb\Conditions\Classes\AbstractConditionableEventHandler;

class NestedFormElementConditionableEventHandler extends AbstractConditionableEventHandler
{

    public function __construct()
    {
        $this->getModelClass()::extend(function ($model) {
            $model->bindEvent('model.afterSave', function () use ($model) {
                /**
                 * Force the expando model to set the conditions attribute.
                 * Otherwise, Conditionable syncConditions() will not be called.
                 */
                $model->expandoAfterSave();
            });
        });
    }

    protected function getModelClass(): string
    {
        return \Tailor\Models\NestedFormItem::class;
    }

    protected function getTab(): ?string
    {
        return null;
    }

    protected function getLabel(): ?string
    {
        return 'Element Conditions';
    }

    protected function getComment(): ?string
    {
        return 'Optional conditions required for this element to be visible';
    }
}
