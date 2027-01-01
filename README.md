# Infrangible Contact Reason

Lets customers select a reason in the contact form, for example "Return", "Invoice" or "Product question". The message
goes directly to the people who take care of it.

## How it works

- **Reasons in one table:** the name, the recipients and the email template of each reason, in the order of the form.
- **Several recipients:** separate the email addresses with commas. A reason without recipients uses the general
  address of the contact form.
- **Own email template:** every reason can have its own template. The included one shows the reason in the subject and
  in the text, so that emails can be sorted by rules.
- **Required or optional:** checked in the browser and on the server.
- **Per store view:** each language can have its own names and recipients.
- **No changed template:** the field uses the place that Magento provides for more fields, so forms of a theme keep
  working as long as they have the container `form.additional.info`.

Recipients are checked when saving and are never shown in the shop.

Messages that are sent with GraphQL have no reason and go to the general address, as before.

## Configuration

Stores > Configuration > Infrangible Solutions > Contact Reason, per store view.

| Setting         | Default | Description                                                   |
|-----------------|---------|---------------------------------------------------------------|
| Reasons         | none    | the table; without any reasons, the contact form is unchanged |
| Reason Required | Yes     | whether customers have to select a reason                     |

### Email templates

Create your own templates in Marketing > Email Templates, based on "Contact Form with Reason". Besides the values of
Magento (`data.name`, `data.email`, `data.telephone` and `data.comment`), there is `{{var data.reason}}` with the name
of the reason. The sender is the one in the settings of the contact form.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

The module works with Luma and with the Hyvä theme.

## Installation

```bash
composer require infrangible/m2-contact-reason
bin/magento module:enable Infrangible_ContactReason
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Contact Reason is licensed under the MIT License - see the LICENSE file for details.
