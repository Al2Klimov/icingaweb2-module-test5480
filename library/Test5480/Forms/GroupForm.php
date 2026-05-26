<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Forms;

use Icinga\Web\Form\ConfigSectionForm;

/**
 * ConfigSectionForm with deletion disabled via the fluent setter in the controller.
 *
 * Manages sections in groups.ini. Groups can be renamed but not deleted through
 * this form — deletion is handled separately. The controller calls
 * $form->setAllowDeletion(false) before handleRequest().
 */
class GroupForm extends ConfigSectionForm
{
    protected function assemble(): void
    {
        $this->addSectionNameElement(['label' => $this->translate('Group Name')]);

        $this->addElement('text', 'description', [
            'label' => $this->translate('Description'),
        ]);

        $this->addElement('text', 'parent', [
            'label'       => $this->translate('Parent Group'),
            'description' => $this->translate('Name of the parent group, if any'),
        ]);

        $this->addButtonElements();
    }
}
