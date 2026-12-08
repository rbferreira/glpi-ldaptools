<?php

/**
 * -------------------------------------------------------------------------
 * ldaptools plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * @author    François Legastelois
 * @author    Rafael Ferreira (GLPI 11 adaptation + enhancements)
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

Session::checkRight('config', UPDATE);

// GLPI 12 requires the user to re-enter the password before LDAP directories can be read
// (valid for 15 min). The AJAX tests cannot show that prompt, so ask for it here, before
// the page that runs them. The method does not exist on GLPI 11.
if (method_exists(AuthLDAP::class, 'checkReAuthenticationOrRedirect')) {
    AuthLDAP::checkReAuthenticationOrRedirect();
}

Html::header(
    PluginLdaptoolsTest::getTypeName(Session::getPluralNumber()),
    $_SERVER['PHP_SELF'],
    'tools',
    'PluginLdaptoolsMenu',
    'test',
);

PluginLdaptoolsTest::showResult();

Html::footer();
