{*
 * kwtSMS - Help Tab Template
 *
 * Static HTML content with setup guide, features, and support links.
 *}
{* 2026-12-06 08:25 +03: colour literals replaced by var(--kwtsms-*, light value) tokens from views/css/admin.css; look unchanged, #2225 *}

<div class="row">
  <div class="col-md-8">

    {* Getting Started *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-rocket"></i> {l s='Getting Started' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <ol>
          <li>{l s='Create an account at kwtsms.com.' mod='kwtsms'}</li>
          <li>{l s='In your kwtSMS account, open the API page and get your API username and API password.' mod='kwtsms'}</li>
          <li>{l s='Register a Sender ID. It must be approved before you use it.' mod='kwtsms'}</li>
          <li>{l s='Add credits to your account.' mod='kwtsms'}</li>
        </ol>
      </div>
    </div>

    {* Setup Guide *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-list-ol"></i> {l s='Setup Guide' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <ol>
          <li>{l s='Open the Gateway tab, enter your API username and API password, then click Connect.' mod='kwtsms'}</li>
          <li>{l s='Choose your Sender ID and the default country code (965 for Kuwait).' mod='kwtsms'}</li>
          <li>{l s='Turn on Test Mode and SMS sending, save, then send a test SMS.' mod='kwtsms'}</li>
          <li>{l s='Open the Settings tab, enter the admin phone numbers, and turn on the messages you want.' mod='kwtsms'}</li>
          <li>{l s='Open the Templates tab to change the English and Arabic texts.' mod='kwtsms'}</li>
          <li>{l s='Add the Cron URL from the Gateway tab to your server, so the balance and Sender IDs update every day.' mod='kwtsms'}</li>
          <li>{l s='When the tests are fine, turn off Test Mode.' mod='kwtsms'}</li>
        </ol>
      </div>
    </div>

    {* Features *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-star"></i> {l s='Features' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>{l s='Integration' mod='kwtsms'}</th>
              <th>{l s='Description' mod='kwtsms'}</th>
              <th>{l s='Recipients' mod='kwtsms'}</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>{l s='Order Placed' mod='kwtsms'}</strong></td>
              <td>{l s='SMS when a customer places a new order.' mod='kwtsms'}</td>
              <td>{l s='Customer and admin' mod='kwtsms'}</td>
            </tr>
            <tr>
              <td><strong>{l s='Order Status Changed' mod='kwtsms'}</strong></td>
              <td>{l s='SMS when the order status changes, for example shipped or delivered.' mod='kwtsms'}</td>
              <td>{l s='Customer' mod='kwtsms'}</td>
            </tr>
            <tr>
              <td><strong>{l s='New Customer Registered' mod='kwtsms'}</strong></td>
              <td>{l s='Welcome SMS when a new customer registers.' mod='kwtsms'}</td>
              <td>{l s='Customer and admin' mod='kwtsms'}</td>
            </tr>
            <tr>
              <td><strong>{l s='Payment Confirmed' mod='kwtsms'}</strong></td>
              <td>{l s='SMS when the payment of an order is confirmed.' mod='kwtsms'}</td>
              <td>{l s='Customer and admin' mod='kwtsms'}</td>
            </tr>
            <tr>
              <td><strong>{l s='Low Stock Alert' mod='kwtsms'}</strong></td>
              <td>{l s='SMS when the stock of a product falls below the limit you set.' mod='kwtsms'}</td>
              <td>{l s='Admin' mod='kwtsms'}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    {* Sender ID *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-tag"></i> {l s='About Sender IDs' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <p>{l s='The Sender ID is the name your customers see as the sender of the SMS.' mod='kwtsms'}</p>
        <ul>
          <li>{l s='Register your Sender ID in your kwtSMS account.' mod='kwtsms'}</li>
          <li>{l s='After approval it appears in the list on the Gateway tab.' mod='kwtsms'}</li>
          <li>{l s='A Sender ID that is not approved cannot send.' mod='kwtsms'}</li>
        </ul>
      </div>
    </div>

    {* Test Mode *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-flask"></i> {l s='Test Mode' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <p>{l s='In Test Mode, the message goes to your kwtSMS queue and is not delivered to the phone.' mod='kwtsms'}</p>
        <ul>
          <li>{l s='Test messages hold credits. Delete them from the queue in your kwtSMS account to get the credits back.' mod='kwtsms'}</li>
          <li>{l s='The Logs tab marks test messages with the word Test.' mod='kwtsms'}</li>
          <li>{l s='Turn off Test Mode when you are ready to send to your customers.' mod='kwtsms'}</li>
        </ul>
      </div>
    </div>

  </div>

  {* Sidebar *}
  <div class="col-md-4">

    {* Module Info *}
    <div class="panel" style="border-top: 3px solid var(--kwtsms-orange, #FFA200);">
      <div class="panel-heading">
        <i class="icon-info-circle"></i> {l s='Module Info' mod='kwtsms'}
      </div>
      <div class="panel-body text-center">
        <img src="{$module_dir|escape:'html':'UTF-8'}views/img/kwtsms_logo.png"
             alt="kwtSMS" style="height: 48px; margin-bottom: 12px;" />
        <p><strong>kwtSMS - SMS Notifications &amp; Alerts</strong></p>
        <p class="text-muted">{l s='Version' mod='kwtsms'} <bdi>{$module_version|escape:'html':'UTF-8'}</bdi></p>
      </div>
    </div>

    {* Support *}
    <div class="panel" style="border-top: 3px solid var(--kwtsms-blue, #79CCF2);">
      <div class="panel-heading">
        <i class="icon-life-ring"></i> {l s='Support' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <ul class="list-unstyled">
          <li style="margin-bottom: 8px;">
            <i class="icon-globe"></i>
            <a href="https://kwtsms.com" target="_blank" rel="noopener">kwtsms.com</a>
          </li>
          <li style="margin-bottom: 8px;">
            <i class="icon-envelope"></i>
            <a href="mailto:support@kwtsms.com">support@kwtsms.com</a>
          </li>
          <li style="margin-bottom: 8px;">
            <i class="icon-book"></i>
            <a href="https://www.kwtsms.com/api-documentation.html" target="_blank" rel="noopener">{l s='API Documentation' mod='kwtsms'}</a>
          </li>
        </ul>
      </div>
    </div>

    {* Quick Links *}
    <div class="panel">
      <div class="panel-heading">
        <i class="icon-link"></i> {l s='Quick Links' mod='kwtsms'}
      </div>
      <div class="panel-body">
        <ul class="list-unstyled">
          <li style="margin-bottom: 8px;">
            <a href="{$admin_link|escape:'html':'UTF-8'}&amp;tab=gateway">
              <i class="icon-plug"></i> {l s='Gateway Settings' mod='kwtsms'}
            </a>
          </li>
          <li style="margin-bottom: 8px;">
            <a href="{$admin_link|escape:'html':'UTF-8'}&amp;tab=settings">
              <i class="icon-cogs"></i> {l s='Integration Settings' mod='kwtsms'}
            </a>
          </li>
          <li style="margin-bottom: 8px;">
            <a href="{$admin_link|escape:'html':'UTF-8'}&amp;tab=templates">
              <i class="icon-file-text"></i> {l s='SMS Templates' mod='kwtsms'}
            </a>
          </li>
          <li style="margin-bottom: 8px;">
            <a href="{$admin_link|escape:'html':'UTF-8'}&amp;tab=logs">
              <i class="icon-list"></i> {l s='View Logs' mod='kwtsms'}
            </a>
          </li>
        </ul>
      </div>
    </div>

  </div>
</div>
