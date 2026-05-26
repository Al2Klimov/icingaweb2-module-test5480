<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Forms;

use Icinga\Web\Form\ConfigSectionForm;

/**
 * ConfigSectionForm with rename disabled via class property.
 *
 * Manages sections in backends.ini. The section name (backend identifier) is
 * fixed at creation time — renaming is not allowed. Deletion is still possible.
 */
class BackendForm extends ConfigSectionForm
{
    protected bool $allowRename = false;

    protected function assemble(): void
    {
        // addSectionNameElement() internally checks isCreateForm() and allowRename().
        // On a create form it always adds the element; on an edit form with
        // allowRename = false it returns early and adds nothing — so the same call
        // works for both cases.
        $this->addSectionNameElement(['label' => $this->translate('Backend Name')]);

        $this->addElement('text', 'host', [
            'label'    => $this->translate('Host'),
            'required' => true,
        ]);

        $this->addElement('number', 'port', [
            'label'       => $this->translate('Port'),
            'placeholder' => '5432',
        ]);

        $this->addElement('text', 'username', [
            'label' => $this->translate('Username'),
        ]);

        $this->addElement('password', 'password', [
            'label'       => $this->translate('Password'),
            'renderPassword' => true,
        ]);

        $this->addButtonElements();
    }
}
