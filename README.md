# Spacious List for FreeScout

Restores the earlier conversation list of FreeScout 1.8.255: the folder heading, the list as a rounded card with margins around it, larger avatars and taller rows.

![Spacious List](screenshot.png)

**A note from the author.** I think the compact list that FreeScout ships today is the better design: it shows more conversations per screen, which matters to people who work tickets all day. This module was made on request ([freescout#5970](https://github.com/freescout-help-desk/freescout/issues/5970)) for those who prefer the roomier look. It is not a recommendation.

**Not maintained.** The module is provided as is. It will not be updated for later FreeScout versions, and this repository will probably be archived after a while. If a future FreeScout update changes the list again, the module may stop matching; deactivate it and nothing is left behind.

It only adds one stylesheet. Nothing is changed in the database, and phones keep the standard list.

## Install

1. Download [SpaciousList.zip](https://github.com/jamesweech/freescout-spacious-list/releases/latest/download/SpaciousList.zip) and unzip it.
2. Copy the `SpaciousList` folder into the `Modules` folder of your FreeScout installation, so that you have `Modules/SpaciousList/module.json`.
3. In FreeScout open **Manage » Modules** and click **Activate** next to **Spacious List**.

If the list still looks the same, reload the page with Ctrl+F5 (Cmd+Shift+R on a Mac).

## Remove

Click **Deactivate** on the Modules page. The compact list is back straight away.

## Requirements

FreeScout 1.8.256 or newer.

## License

AGPL-3.0
