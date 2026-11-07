<?php

return [
    'title' => 'Newsletter Sender Accounts', 'manage' => 'Manage sender accounts',
    'account' => 'Sender account', 'automatic' => 'Automatic by recipient type',
    'add' => 'Add account', 'edit' => 'Edit account', 'save' => 'Save account', 'saved' => 'Sender account saved.',
    'description' => 'Save email accounts authorized to send newsletters. Active accounts can be selected when composing a newsletter.',
    'permission' => 'The sender address must be a mailbox or an address authorized by your email provider. Saving an account does not verify SMTP authentication.',
    'empty' => 'No saved accounts yet. The existing sender configuration is still used for automatic selection.',
    'active' => 'Active', 'inactive' => 'Inactive', 'default' => 'Default',
    'default_academic' => 'Default for Academic Peer', 'default_employer' => 'Default for Employer Peer',
    'inactive_default' => 'Activate the account before making it a default sender.',
    'password_hint' => 'Passwords are encrypted and never displayed again. Leave blank when editing to keep the existing password.',
    'fields' => ['label' => 'Account name', 'from_address' => 'Sender email address', 'from_name' => 'Sender name',
        'host' => 'SMTP server', 'port' => 'SMTP port', 'encryption' => 'Connection security', 'username' => 'SMTP username', 'password' => 'SMTP password'],
];
