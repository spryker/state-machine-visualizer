<?php

/**
 * This file is part of the Spryker Suite.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace PyzTest\Yves\Newsletter\Presentation;

use Generated\Shared\DataBuilder\CustomerBuilder;
use PyzTest\Yves\Application\PageObject\Homepage;
use PyzTest\Yves\Customer\PageObject\CustomerNewsletterPage;
use PyzTest\Yves\Customer\PageObject\CustomerOverviewPage;
use PyzTest\Yves\Newsletter\NewsletterPresentationTester;
use PyzTest\Yves\Newsletter\PageObject\NewsletterSubscriptionHomePage;

/**
 * Auto-generated group annotations
 *
 * @group PyzTest
 * @group Yves
 * @group Newsletter
 * @group Presentation
 * @group NewsletterSubscriptionCest
 * Add your own group annotations below this line
 */
class NewsletterSubscriptionCest
{
    /**
     * @param \PyzTest\Yves\Newsletter\NewsletterPresentationTester $i
     *
     * @return void
     */
    public function _before(NewsletterPresentationTester $i): void
    {
        $i->amYves();
    }

    /**
     * @param \PyzTest\Yves\Newsletter\NewsletterPresentationTester $i
     *
     * @return void
     */
    public function iCanSubscribeWithAnUnsubscribedEmail(NewsletterPresentationTester $i): void
    {
        $i->wantTo('Submit the homepage newsletter form with a fresh email address that has never been subscribed.');
        $i->expect('A success message confirms the subscription was accepted.');

        $i->amOnPage(Homepage::URL_EN);

        $customerTransfer = $this->buildCustomerTransfer();

        $i->fillField(NewsletterSubscriptionHomePage::FORM_SELECTOR, $customerTransfer->getEmail());
        $i->click(NewsletterSubscriptionHomePage::FORM_SUBMIT);

        $i->seeInPageSource(NewsletterSubscriptionHomePage::SUCCESS_MESSAGE);
    }

    /**
     * @param \PyzTest\Yves\Newsletter\NewsletterPresentationTester $i
     *
     * @return void
     */
    public function iCanNotSubscribeWithAnAlreadySubscribedEmail(NewsletterPresentationTester $i): void
    {
        $i->wantTo('Submit the homepage newsletter form with an email address that is already subscribed.');
        $i->expect('An error message is shown indicating the address is already subscribed.');

        $i->amOnPage(Homepage::URL_EN);

        $customerTransfer = $this->buildCustomerTransfer();

        $i->haveAnAlreadySubscribedEmail($customerTransfer->getEmail());

        $i->fillField(NewsletterSubscriptionHomePage::FORM_SELECTOR, $customerTransfer->getEmail());
        $i->click(NewsletterSubscriptionHomePage::FORM_SUBMIT);

        $i->seeInPageSource(NewsletterSubscriptionHomePage::ERROR_MESSAGE);
    }

    /**
     * @param \PyzTest\Yves\Newsletter\NewsletterPresentationTester $i
     *
     * @return void
     */
    public function subscribedEmailIsLinkedWithCustomerAfterRegistration(NewsletterPresentationTester $i): void
    {
        $i->wantTo('Subscribe to the newsletter as a guest and then register a customer account with the same email.');
        $i->expect('The guest subscription is carried over and shown as active on the customer overview page.');

        $i->amOnPage(Homepage::URL_EN);

        $customerTransfer = $this->buildCustomerTransfer();

        $i->fillField(NewsletterSubscriptionHomePage::FORM_SELECTOR, $customerTransfer->getEmail());
        $i->click(NewsletterSubscriptionHomePage::FORM_SUBMIT);

        $i->amLoggedInCustomer($customerTransfer->toArray());

        $i->amOnPage(CustomerOverviewPage::URL);
        $i->see(CustomerOverviewPage::NEWSLETTER_SUBSCRIBED);
    }

    /**
     * @param \PyzTest\Yves\Newsletter\NewsletterPresentationTester $i
     *
     * @return void
     */
    public function subscribedEmailCanBeUnsubscribedByCustomerAfterRegistration(NewsletterPresentationTester $i): void
    {
        $i->wantTo('Subscribe to the newsletter as a guest and then unsubscribe as a registered customer.');
        $i->expect('The subscription is removed and the newsletter checkbox is unchecked.');

        $i->amOnPage(Homepage::URL_EN);

        $customerTransfer = $this->buildCustomerTransfer();

        $i->fillField(NewsletterSubscriptionHomePage::FORM_SELECTOR, $customerTransfer->getEmail());
        $i->click(NewsletterSubscriptionHomePage::FORM_SUBMIT);

        $i->amLoggedInCustomer($customerTransfer->toArray());

        $i->amOnPage(CustomerOverviewPage::URL);
        $i->see(CustomerOverviewPage::NEWSLETTER_SUBSCRIBED);

        $i->amOnPage(CustomerNewsletterPage::URL);
        $i->click(CustomerNewsletterPage::FORM_FIELD_SELECTOR_NEWSLETTER_SUBSCRIPTION);
        $i->click(CustomerNewsletterPage::BUTTON_SUBMIT);
        $i->seeInSource(CustomerNewsletterPage::SUCCESS_MESSAGE_UN_SUBSCRIBED);

        $i->dontSeeCheckboxIsChecked(CustomerNewsletterPage::FORM_FIELD_SELECTOR_NEWSLETTER_SUBSCRIPTION_INPUT);
    }

    /**
     * @return \Generated\Shared\Transfer\CustomerTransfer|\Spryker\Shared\Kernel\Transfer\AbstractTransfer
     */
    protected function buildCustomerTransfer()
    {
        return (new CustomerBuilder())->build();
    }
}
