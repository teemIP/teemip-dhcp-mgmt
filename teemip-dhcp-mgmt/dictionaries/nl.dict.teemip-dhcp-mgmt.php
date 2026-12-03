<?php
/*
 * @copyright   Copyright (C) 2022 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class: DHCPOption
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOption' => 'DHCP-optie',
	'Class:DHCPOption+' => '',
	'Class:DHCPOption/Attribute:name' => 'Naam',
	'Class:DHCPOption/Attribute:name+' => '',
	'Class:DHCPOption/Attribute:isc_name' => 'ISC-naam',
	'Class:DHCPOption/Attribute:isc_name+' => '',
	'Class:DHCPOption/Attribute:code' => 'Code',
	'Class:DHCPOption/Attribute:code+' => '',
	'Class:DHCPOption/Attribute:dhcpv4' => 'DHCPv4',
	'Class:DHCPOption/Attribute:dhcpv4+' => '',
	'Class:DHCPOption/Attribute:dhcpv4/Value:yes' => 'Ja',
	'Class:DHCPOption/Attribute:dhcpv4/Value:no' => 'Nee',
	'Class:DHCPOption/Attribute:type' => 'Type',
	'Class:DHCPOption/Attribute:type+' => '',
	'Class:DHCPOption/Attribute:description' => 'Omschrijving',
	'Class:DHCPOption/Attribute:description+' => '',
	'Class:DHCPOption/Attribute:value' => 'Waarde',
	'Class:DHCPOption/Attribute:value+' => '',
	'Class:DHCPOption/Attribute:org_id' => 'Organisatie',
	'Class:DHCPOption/Attribute:org_id+' => '',
	'Class:DHCPOption/Attribute:org_name' => 'Naam organisatie',
	'Class:DHCPOption/Attribute:org_name+' => '',
));

//
// Class: DHCPOptionGlobal
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionGlobal/Name' => '%1$s',
	'Class:DHCPOptionGlobal' => 'Globale DHCP-optie',
	'Class:DHCPOptionGlobal+' => 'DHCP-optie met globaal geldigheidsbereik',
	'DHCPOptionGlobal:General' => 'DHCP-attributen',
	'DHCPOptionGlobal:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionSharedNetwork
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionSharedNetwork/Name' => '%1$s',
	'Class:DHCPOptionSharedNetwork' => 'DHCP-optie voor gedeeld netwerk',
	'Class:DHCPOptionSharedNetwork+' => 'DHCP-optie met een gedeeld netwerk als geldigheidsbereik',
	'Class:DHCPOptionSharedNetwork/Attribute:vlan_id' => 'VLAN',
	'Class:DHCPOptionSharedNetwork/Attribute:vlan_id+' => '',
	'Class:DHCPOptionSharedNetwork/Attribute:vlan_tag' => 'VLAN-tag',
	'Class:DHCPOptionSharedNetwork/Attribute:vlan_tag+' => '',
	'DHCPOptionSharedNetwork:General' => 'DHCP-attributen',
	'DHCPOptionSharedNetwork:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionSubnet/Name' => '%1$s',
	'Class:DHCPOptionSubnet' => 'DHCP-optie voor subnet',
	'Class:DHCPOptionSubnet+' => 'DHCP-optie met een subnet als geldigheidsbereik',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_id_finalclass_recall' => 'Type IP-subnet',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_id_finalclass_recall+' => '',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_id' => 'Subnet',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_id+' => '',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_name' => 'Naam subnet',
	'Class:DHCPOptionSubnet/Attribute:ipsubnet_name+' => '',
	'DHCPOptionSubnet:General' => 'DHCP-attributen',
	'DHCPOptionSubnet:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionPool
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionPool/Name' => '%1$s',
	'Class:DHCPOptionPool' => 'DHCP-optie voor pool',
	'Class:DHCPOptionPool+' => 'DHCP-optie met een pool als geldigheidsbereik',
	'Class:DHCPOptionPool/Attribute:iprange_id_finalclass_recall' => 'Type IP-bereik',
	'Class:DHCPOptionPool/Attribute:iprange_id_finalclass_recall+' => '',
	'Class:DHCPOptionPool/Attribute:iprange_id' => 'IP-bereik',
	'Class:DHCPOptionPool/Attribute:iprange_id+' => '',
	'Class:DHCPOptionPool/Attribute:iprange_name' => 'Naam IP-bereik',
	'Class:DHCPOptionPool/Attribute:iprange_name+' => '',
	'DHCPOptionPool:General' => 'DHCP-attributen',
	'DHCPOptionPool:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionClass
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionClass/Name' => '%1$s',
	'Class:DHCPOptionClass' => 'DHCP-optie voor klasse',
	'Class:DHCPOptionClass+' => 'DHCP-optie met een klasse als geldigheidsbereik',
	'Class:DHCPOptionClass/Attribute:dhcpclass_id' => 'Klasse',
	'Class:DHCPOptionClass/Attribute:dhcpclass_id+' => '',
	'Class:DHCPOptionClass/Attribute:dhcpclass_name' => 'Naam DHCP-klasse',
	'Class:DHCPOptionClass/Attribute:dhcpclass_name+' => '',
	'DHCPOptionClass:General' => 'DHCP-attributen',
	'DHCPOptionClass:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionSubClass
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionSubClass/Name' => '%1$s',
	'Class:DHCPOptionSubClass' => 'DHCP-optie voor subklasse',
	'Class:DHCPOptionSubClass+' => 'DHCP-optie met een subklasse als geldigheidsbereik',
	'Class:DHCPOptionSubClass/Attribute:dhcpclass_id' => 'Klasse',
	'Class:DHCPOptionSubClass/Attribute:dhcpclass_id+' => '',
	'Class:DHCPOptionSubClass/Attribute:dhcpclass_name' => 'Naam DHCP-klasse',
	'Class:DHCPOptionSubClass/Attribute:dhcpclass_name+' => '',
	'Class:DHCPOptionSubClass/Attribute:dhcpsubclass_id' => 'Subklasse',
	'Class:DHCPOptionSubClass/Attribute:dhcpsubclass_id+' => '',
	'Class:DHCPOptionSubClass/Attribute:dhcpsubclass_name' => 'Naam DHCP-subklasse',
	'Class:DHCPOptionSubClass/Attribute:dhcpsubclass_name+' => '',
	'DHCPOptionSubClass:General' => 'DHCP-attributen',
	'DHCPOptionSubClass:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPOptionHost
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPOptionHost/Name' => '%1$s',
	'Class:DHCPOptionHost' => 'DHCP-optie voor host',
	'Class:DHCPOptionHost+' => 'DHCP-optie met een host als geldigheidsbereik',
	'Class:DHCPOptionHost/Attribute:physicaldevice_id' => 'Host',
	'Class:DHCPOptionHost/Attribute:physicaldevice_id+' => '',
	'Class:DHCPOptionHost/Attribute:physicaldevice_name' => 'Naam host',
	'Class:DHCPOptionHost/Attribute:physicaldevice_name+' => '',
	'DHCPOptionHost:General' => 'DHCP-attributen',
	'DHCPOptionHost:Scope' => 'Geldigheidsbereik',
));

//
// Class: DHCPClass
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPClass/Name' => '%1$s',
	'Class:DHCPClass' => 'DHCP-klasse',
	'Class:DHCPClass+' => '',
));

//
// Class: DHCPSubClass
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DHCPSubClass/Name' => '%1$s',
	'Class:DHCPSubClass' => 'DHCP-subklasse',
	'Class:DHCPSubClass+' => '',
	'Class:DHCPSubClass/Attribute:dhcpclass_id' => 'DHCP-klasse',
	'Class:DHCPSubClass/Attribute:dhcpclass_id+' => '',
	'Class:DHCPSubClass/Attribute:dhcpclass_name' => 'Naam DHCP-klasse',
	'Class:DHCPSubClass/Attribute:dhcpclass_name+' => '',
));

//
// Class: VLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VLAN/Tab:dhcpoptionsharednetworks_list' => 'DHCP-opties',
	'Class:VLAN/Tab:dhcpoptionsharednetworks_list+' => 'Lijst van alle DHCP-opties die aan het VLAN gekoppeld zijn',
));

//
// Class: IPSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPSubnet/Tab:dhcpoptionsubnets_list' => 'DHCP-opties',
	'Class:IPSubnet/Tab:dhcpoptionsubnets_list+' => 'Lijst van alle DHCP-opties die aan het subnet gekoppeld zijn',
));

//
// Class: IPRange
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPRange/Tab:dhcpoptionpools_list' => 'DHCP-opties',
	'Class:IPRange/Tab:dhcpoptionpools_list+' => 'Lijst van alle DHCP-opties die aan het IP-bereik gekoppeld zijn',
));

//
// Class: PhysicalDevice
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:PhysicalDevice/Tab:dhcpoptionhosts_list' => 'DHCP-opties',
	'Class:PhysicalDevice/Tab:dhcpoptionhosts_list+' => 'Lijst van alle DHCP-opties die aan het fysieke apparaat gekoppeld zijn',
));

//
// Management of options
//
Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:DHCPManagement' => 'DHCP-beheer',
	'Menu:DHCPSpace' => 'DHCP-ruimte',
	'Menu:DHCPSpace:Infrastructure' => 'Infrastructuur',
	'Title:DHCPServers' => 'DHCP-servers',
	'Title:DHCPRanges' => 'DHCP-bereiken',
	'Menu:DHCPSpace:Options' => 'Opties',
	'Menu:DHCPServers' => 'Servers',
	'Menu:DHCPServers+' => 'Lijst van functionele CI\'s die als DHCP-server aan een IP-bereik gekoppeld zijn',
	'Menu:DHCPRanges' => 'Bereiken',
	'Menu:DHCPRanges+' => 'Lijst van alle IP-bereiken die als DHCP-pool ingesteld zijn',
	'Menu:DHCPOptions' => 'DHCP-opties',
	'Menu:NewDHCPOption' => 'Nieuwe optie',
	'Menu:NewDHCPOption+' => 'Nieuwe DHCP-optie',
	'Menu:SearchDHCPOption' => 'Opties zoeken',
	'Menu:SearchDHCPOption+' => 'DHCP-opties zoeken',
	'Menu:DHCPGlobalOption' => 'Globaal',
	'Menu:DHCPGlobalOption+' => 'Globale DHCP-opties',
	'Menu:DHCPSharedNetworkOption' => 'Gedeelde netwerken',
	'Menu:DHCPSharedNetworkOption+' => 'DHCP-opties voor gedeelde netwerken',
	'Menu:DHCPSubnetOption' => 'Subnets',
	'Menu:DHCPSubnetOption+' => 'DHCP-opties voor subnets',
	'Menu:DHCPPoolOption' => 'Pools',
	'Menu:DHCPPoolOption+' => 'DHCP-opties voor pools',
	'Menu:DHCPClassOption' => 'Klassen',
	'Menu:DHCPClassOption+' => 'DHCP-opties voor klassen',
	'Menu:DHCPSubClassOption' => 'Subklassen',
	'Menu:DHCPSubClassOption+' => 'DHCP-opties voor subklassen',
	'Menu:DHCPHostOption' => 'Hosts',
	'Menu:DHCPHostOption+' => 'DHCP-opties voor hosts',
));
