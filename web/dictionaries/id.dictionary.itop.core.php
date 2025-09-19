<?php
// Copyright (C) 2010-2012 Combodo SARL
//
//   This file is part of iTop.
//
//   iTop is free software; you can redistribute it and/or modify	
//   it under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, either version 3 of the License, or
//   (at your option) any later version.
//
//   iTop is distributed in the hope that it will be useful,
//   but WITHOUT ANY WARRANTY; without even the implied warranty of
//   MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
//   GNU Affero General Public License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with iTop. If not, see <http://www.gnu.org/licenses/>


/**
 * Localized data
 *
 * @copyright   Copyright (C) 2010-2012 Combodo SARL
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Core:DeletedObjectLabel' => '%1s (dihapus)',
	'Core:DeletedObjectTip' => 'Objek sudah dihapus on %1$s (%2$s)',

	'Core:UnknownObjectLabel' => 'Objek tidak ditemukan (class: %1$s, id: %2$d)',
	'Core:UnknownObjectTip' => 'Objek tidak dapat ditemukan. Kemungkinan objek tersebut sudah dihapus beberapa waktu lalu dan dilakukan secara permanen.',

	'Core:AttributeLinkedSet' => 'Larik objek',
	'Core:AttributeLinkedSet+' => 'Sejenis objek dari kelas atau sub kelas yang sama ',

	'Core:AttributeLinkedSetIndirect' => 'Larik Objek (N-N)',
	'Core:AttributeLinkedSetIndirect+' => 'Sejenis objek [sub kelas] dari kelas yang sama',

	'Core:AttributeInteger' => 'Integer',
	'Core:AttributeInteger+' => 'Nilai Numerik (dapat bernilai negatif)',

	'Core:AttributeDecimal' => 'Desimal',
	'Core:AttributeDecimal+' => 'Nilai Desimal  (dapat bernilai negatif)',

	'Core:AttributeBoolean' => 'Boolean',
	'Core:AttributeBoolean+' => 'Boolean',

	'Core:AttributeString' => 'String',
	'Core:AttributeString+' => 'String Alfanumerik',

	'Core:AttributeClass' => 'Kelas',
	'Core:AttributeClass+' => 'Kelas',

	'Core:AttributeApplicationLanguage' => 'Bahasa Pengguna',
	'Core:AttributeApplicationLanguage+' => 'Bahasa dan Negara (ID ID)',

	'Core:AttributeFinalClass' => 'Kelas (auto)',
	'Core:AttributeFinalClass+' => 'Kelas nyata objek  (secara otomatis dibuat oleh proses inti)',

	'Core:AttributePassword' => 'Password',
	'Core:AttributePassword+' => 'Password dari sebuh perangkat luar',

 	'Core:AttributeEncryptedString' => 'String Terenkripsi',
	'Core:AttributeEncryptedString+' => 'String terenkripsi dengan sebuah kunci lokal',

	'Core:AttributeText' => 'Teks',
	'Core:AttributeText+' => 'Karakter string dalam beberapa baris',

	'Core:AttributeHTML' => 'HTML',
	'Core:AttributeHTML+' => 'String HTML ',

	'Core:AttributeEmailAddress' => 'Alamat Email',
	'Core:AttributeEmailAddress+' => 'Alamat Email',

	'Core:AttributeIPAddress' => 'Alamat IP',
	'Core:AttributeIPAddress+' => 'Alamat IP',

	'Core:AttributeOQL' => 'OQL',
	'Core:AttributeOQL+' => 'Ekspresi Object Query Langage ',

	'Core:AttributeEnum' => 'Enum',
	'Core:AttributeEnum+' => 'Daftar pradefinisi string alfanumerik',

	'Core:AttributeTemplateString' => 'Template string',
	'Core:AttributeTemplateString+' => 'String dengan bantuan isian',

	'Core:AttributeTemplateText' => 'Template teks',
	'Core:AttributeTemplateText+' => 'Text dengan bantuan isian',

	'Core:AttributeTemplateHTML' => 'Template HTML',
	'Core:AttributeTemplateHTML+' => 'HTML dengan bantuan isian',

	'Core:AttributeDateTime' => 'Tanggal/Waktu',
	'Core:AttributeDateTime+' => 'Tanggal dan Waktu (tahun-bulan-hari hh:mm:ss)',
	'Core:AttributeDateTime?SmartSearch' => '
<p>
	Date format:<br/>
	<b>yyyy-mm-dd hh:mm:ss</b><br/>
	Example: 2011-07-19 18:40:00
</p>
<p>
Operators:<br/>
	<b>&gt;</b><em>date</em><br/>
	<b>&lt;</b><em>date</em><br/>
	<b>[</b><em>date</em>,<em>date</em><b>]</b>
</p>
<p>
If the time is omitted, it defaults to 00:00:00
</p>',

	'Core:AttributeDate' => 'Tanggal',
	'Core:AttributeDate+' => 'Tanggal (tahun-bulan-hari)',
	'Core:AttributeDate?SmartSearch' => '
<p>
	Date format:<br/>
	<b>yyyy-mm-dd</b><br/>
	Example: 2011-07-19
</p>
<p>
Operators:<br/>
	<b>&gt;</b><em>date</em><br/>
	<b>&lt;</b><em>date</em><br/>
	<b>[</b><em>date</em>,<em>date</em><b>]</b>
</p>',

	'Core:AttributeDeadline' => 'Tenggat Waktu',
	'Core:AttributeDeadline+' => 'Tanggal, tercantum secara relatif terhadap waktu saat ini',

	'Core:AttributeExternalKey' => 'Kunci Eksternal',
	'Core:AttributeExternalKey+' => 'Kunci Eksternal atau Tamu',

	'Core:AttributeHierarchicalKey' => 'Kunci Hirarkis',
	'Core:AttributeHierarchicalKey+' => 'Kunci Eksternal (Tamu) terhadap induk kunci',

	'Core:AttributeExternalField' => 'Field Eksternal',
	'Core:AttributeExternalField+' => 'Pemetaan Field terhadap kunci eksternal',

	'Core:AttributeURL' => 'URL',
	'Core:AttributeURL+' => 'URL absolut atau realtif sebagai sebuah string teks',

	'Core:AttributeBlob' => 'Blob',
	'Core:AttributeBlob+' => 'Konten biner (dokumen)',

	'Core:AttributeOneWayPassword' => 'Password Satu arah',
	'Core:AttributeOneWayPassword+' => 'Password satu arah yang terenkripsi (hashed)',

	'Core:AttributeTable' => 'Tabel',
	'Core:AttributeTable+' => 'Larik terindeks berbentuk 2 dimensi',

	'Core:AttributePropertySet' => 'Properties',
	'Core:AttributePropertySet+' => 'List of untyped properties (name and value)',

	'Core:AttributeFriendlyName' => 'Friendly name',
	'Core:AttributeFriendlyName+' => 'Attribute created automatically ; the friendly name is computed after several attributes',

	'Core:FriendlyName-Label' => 'Friendly name',
	'Core:FriendlyName-Description' => 'Friendly name',
));


//////////////////////////////////////////////////////////////////////
// Classes in 'core/cmdb'
//////////////////////////////////////////////////////////////////////
//

//
// Class: CMDBChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChange' => 'Perubahan',
	'Class:CMDBChange+' => 'Pelacakan Perubahan',
	'Class:CMDBChange/Attribute:date' => 'tanggal',
	'Class:CMDBChange/Attribute:date+' => 'tanggal dan waktu pada saat perubahan sudah direkam',
	'Class:CMDBChange/Attribute:userinfo' => 'info lain-lain',
	'Class:CMDBChange/Attribute:userinfo+' => 'informasi yang didefinisikan pelapor',
));

//
// Class: CMDBChangeOp
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOp' => 'Operasi Perubahan',
	'Class:CMDBChangeOp+' => 'Pelacakan operasi perubahan',
	'Class:CMDBChangeOp/Attribute:change' => 'perubahan',
	'Class:CMDBChangeOp/Attribute:change+' => 'perubahan',
	'Class:CMDBChangeOp/Attribute:date' => 'tanggal',
	'Class:CMDBChangeOp/Attribute:date+' => 'tanggal dan waktu perubahan',
	'Class:CMDBChangeOp/Attribute:userinfo' => 'pengguna',
	'Class:CMDBChangeOp/Attribute:userinfo+' => 'yang membuat perubahan',
	'Class:CMDBChangeOp/Attribute:objclass' => 'kelas objek',
	'Class:CMDBChangeOp/Attribute:objclass+' => 'kelas objek',
	'Class:CMDBChangeOp/Attribute:objkey' => 'kode objek',
	'Class:CMDBChangeOp/Attribute:objkey+' => 'kode objek',
	'Class:CMDBChangeOp/Attribute:finalclass' => 'tipe',
	'Class:CMDBChangeOp/Attribute:finalclass+' => '',
));

//
// Class: CMDBChangeOpCreate
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpCreate' => 'pembuatan objek',
	'Class:CMDBChangeOpCreate+' => 'pelacakan pembuatan objek',
));

//
// Class: CMDBChangeOpDelete
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpDelete' => 'Penghapusan Objek',
	'Class:CMDBChangeOpDelete+' => 'Pelacakan penghapusan Objek',
));

//
// Class: CMDBChangeOpSetAttribute
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpSetAttribute' => 'Perubahan Objek',
	'Class:CMDBChangeOpSetAttribute+' => 'Pelacakan perubahan properti objek',
	'Class:CMDBChangeOpSetAttribute/Attribute:attcode' => 'Atribut',
	'Class:CMDBChangeOpSetAttribute/Attribute:attcode+' => 'kode properti yang dirubah',
));

//
// Class: CMDBChangeOpSetAttributeScalar
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpSetAttributeScalar' => 'Perubahan properti',
	'Class:CMDBChangeOpSetAttributeScalar+' => 'pelacakan perubahan properti objek skalar',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:oldvalue' => 'Nilai sebelum',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:oldvalue+' => 'nilai sebelumnya sebuah atribut',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:newvalue' => 'Nilai baru',
	'Class:CMDBChangeOpSetAttributeScalar/Attribute:newvalue+' => 'nilai baru sebuah atribut',
));
// Used by CMDBChangeOp... & derived classes
Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Change:ObjectCreated' => 'Objek dibuat',
	'Change:ObjectDeleted' => 'Objek dihapus',
	'Change:ObjectModified' => 'Objek dimodifikasi',
	'Change:AttName_SetTo_NewValue_PreviousValue_OldValue' => '%1$s  menjadi %2$s (nilai sebelumnya: %3$s)',
	'Change:AttName_SetTo' => '%1$s menjadi %2$s',
	'Change:Text_AppendedTo_AttName' => '%1$s ditambahkan ke %2$s',
	'Change:AttName_Changed_PreviousValue_OldValue' => '%1$s dimodifikasi, nilai sebelumnya: %2$s',
	'Change:AttName_Changed' => '%1$s dimodifikasi',
	'Change:AttName_EntryAdded' => '%1$s dimodifikasi, entri baru ditambahkan.',
	'Change:LinkSet:Added' => 'penambahan %1$s',
	'Change:LinkSet:Removed' => 'penghapusan %1$s',
	'Change:LinkSet:Modified' => 'modifikasi %1$s',
));

//
// Class: CMDBChangeOpSetAttributeBlob
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpSetAttributeBlob' => 'perubahan data',
	'Class:CMDBChangeOpSetAttributeBlob+' => 'pelacakan perubahan data',
	'Class:CMDBChangeOpSetAttributeBlob/Attribute:prevdata' => 'Data Sebelumnya',
	'Class:CMDBChangeOpSetAttributeBlob/Attribute:prevdata+' => 'Konten sebelumnya sebuah atribut',
));

//
// Class: CMDBChangeOpSetAttributeText
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CMDBChangeOpSetAttributeText' => 'perubahan teks',
	'Class:CMDBChangeOpSetAttributeText+' => 'pelacakan perubahan teks',
	'Class:CMDBChangeOpSetAttributeText/Attribute:prevdata' => 'Data Sebelumnya',
	'Class:CMDBChangeOpSetAttributeText/Attribute:prevdata+' => 'Konten sebelumnya sebuah atribut',
));

//
// Class: Event
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Event' => 'Log Event',
	'Class:Event+' => 'Event Internal sebuah aplikasi',
	'Class:Event/Attribute:message' => 'Pesan',
	'Class:Event/Attribute:message+' => 'Deskripsi pendek event',
	'Class:Event/Attribute:date' => 'Tanggal',
	'Class:Event/Attribute:date+' => 'Tanggal dan waktu pada sebuah sebuah perubahan sudah direkam',
	'Class:Event/Attribute:userinfo' => 'Info Pengguna',
	'Class:Event/Attribute:userinfo+' => 'Identifikasi pengguna yang melakukan aksi yang memicu event ini ',
	'Class:Event/Attribute:finalclass' => 'Tipe',
	'Class:Event/Attribute:finalclass+' => '',
));

//
// Class: EventNotification
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EventNotification' => 'Notifikasi Event',
	'Class:EventNotification+' => 'Jejak sebuah notifikasi yang sudah terkirim',
	'Class:EventNotification/Attribute:trigger_id' => 'Pemicu',
	'Class:EventNotification/Attribute:trigger_id+' => 'Akun Pengguna',
	'Class:EventNotification/Attribute:action_id' => 'Pengguna',
	'Class:EventNotification/Attribute:action_id+' => 'Akun Pengguna',
	'Class:EventNotification/Attribute:object_id' => 'Kode Objek',
	'Class:EventNotification/Attribute:object_id+' => 'Kode Objek (kelas yang didefinisikan oleh pemicu ?)',
));

//
// Class: EventNotificationEmail
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EventNotificationEmail' => 'Email emission event',
	'Class:EventNotificationEmail+' => 'Trace of an email that has been sent',
	'Class:EventNotificationEmail/Attribute:to' => 'TO',
	'Class:EventNotificationEmail/Attribute:to+' => 'TO',
	'Class:EventNotificationEmail/Attribute:cc' => 'CC',
	'Class:EventNotificationEmail/Attribute:cc+' => 'CC',
	'Class:EventNotificationEmail/Attribute:bcc' => 'BCC',
	'Class:EventNotificationEmail/Attribute:bcc+' => 'BCC',
	'Class:EventNotificationEmail/Attribute:from' => 'From',
	'Class:EventNotificationEmail/Attribute:from+' => 'Sender of the message',
	'Class:EventNotificationEmail/Attribute:subject' => 'Subject',
	'Class:EventNotificationEmail/Attribute:subject+' => 'Subject',
	'Class:EventNotificationEmail/Attribute:body' => 'Body',
	'Class:EventNotificationEmail/Attribute:body+' => 'Body',
	'Class:EventNotificationEmail/Attribute:attachments' => 'Attachments',
	'Class:EventNotificationEmail/Attribute:attachments+' => '',
));

//
// Class: EventIssue
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EventIssue' => 'Issue event',
	'Class:EventIssue+' => 'Trace of an issue (warning, error, etc.)',
	'Class:EventIssue/Attribute:issue' => 'Issue',
	'Class:EventIssue/Attribute:issue+' => 'What happened',
	'Class:EventIssue/Attribute:impact' => 'Impact',
	'Class:EventIssue/Attribute:impact+' => 'What are the consequences',
	'Class:EventIssue/Attribute:page' => 'Page',
	'Class:EventIssue/Attribute:page+' => 'HTTP entry point',
	'Class:EventIssue/Attribute:arguments_post' => 'Posted arguments',
	'Class:EventIssue/Attribute:arguments_post+' => 'HTTP POST arguments',
	'Class:EventIssue/Attribute:arguments_get' => 'URL arguments',
	'Class:EventIssue/Attribute:arguments_get+' => 'HTTP GET arguments',
	'Class:EventIssue/Attribute:callstack' => 'Callstack',
	'Class:EventIssue/Attribute:callstack+' => 'Call stack',
	'Class:EventIssue/Attribute:data' => 'Data',
	'Class:EventIssue/Attribute:data+' => 'More information',
));

//
// Class: EventWebService
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EventWebService' => 'Web service event',
	'Class:EventWebService+' => 'Trace of an web service call',
	'Class:EventWebService/Attribute:verb' => 'Verb',
	'Class:EventWebService/Attribute:verb+' => 'Name of the operation',
	'Class:EventWebService/Attribute:result' => 'Result',
	'Class:EventWebService/Attribute:result+' => 'Overall success/failure',
	'Class:EventWebService/Attribute:log_info' => 'Info log',
	'Class:EventWebService/Attribute:log_info+' => 'Result info log',
	'Class:EventWebService/Attribute:log_warning' => 'Warning log',
	'Class:EventWebService/Attribute:log_warning+' => 'Result warning log',
	'Class:EventWebService/Attribute:log_error' => 'Error log',
	'Class:EventWebService/Attribute:log_error+' => 'Result error log',
	'Class:EventWebService/Attribute:data' => 'Data',
	'Class:EventWebService/Attribute:data+' => 'Result data',
));

//
// Class: EventLoginUsage
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EventLoginUsage' => 'Login Usage',
	'Class:EventLoginUsage+' => 'Connection to the application',
	'Class:EventLoginUsage/Attribute:user_id' => 'Login',
	'Class:EventLoginUsage/Attribute:user_id+' => 'Login',
	'Class:EventLoginUsage/Attribute:contact_name' => 'User Name',
	'Class:EventLoginUsage/Attribute:contact_name+' => 'User Name',
	'Class:EventLoginUsage/Attribute:contact_email' => 'User Email',
	'Class:EventLoginUsage/Attribute:contact_email+' => 'Email Address of the User',
));

//
// Class: Action
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Action' => 'Custom Action',
	'Class:Action+' => 'User defined action',
	'Class:Action/Attribute:name' => 'Name',
	'Class:Action/Attribute:name+' => '',
	'Class:Action/Attribute:description' => 'Description',
	'Class:Action/Attribute:description+' => '',
	'Class:Action/Attribute:status' => 'Status',
	'Class:Action/Attribute:status+' => 'In production or ?',
	'Class:Action/Attribute:status/Value:test' => 'Being tested',
	'Class:Action/Attribute:status/Value:test+' => 'Being tested',
	'Class:Action/Attribute:status/Value:enabled' => 'In production',
	'Class:Action/Attribute:status/Value:enabled+' => 'In production',
	'Class:Action/Attribute:status/Value:disabled' => 'Inactive',
	'Class:Action/Attribute:status/Value:disabled+' => 'Inactive',
	'Class:Action/Attribute:trigger_list' => 'Related Triggers',
	'Class:Action/Attribute:trigger_list+' => 'Triggers linked to this action',
	'Class:Action/Attribute:finalclass' => 'Type',
	'Class:Action/Attribute:finalclass+' => '',
));

//
// Class: ActionNotification
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ActionNotification' => 'Notification',
	'Class:ActionNotification+' => 'Notification (abstract)',
));

//
// Class: ActionEmail
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ActionEmail' => 'Email notification',
	'Class:ActionEmail+' => '',
	'Class:ActionEmail/Attribute:test_recipient' => 'Test recipient',
	'Class:ActionEmail/Attribute:test_recipient+' => 'Detination in case status is set to "Test"',
	'Class:ActionEmail/Attribute:from' => 'From',
	'Class:ActionEmail/Attribute:from+' => 'Will be sent into the email header',
	'Class:ActionEmail/Attribute:reply_to' => 'Reply to',
	'Class:ActionEmail/Attribute:reply_to+' => 'Will be sent into the email header',
	'Class:ActionEmail/Attribute:to' => 'To',
	'Class:ActionEmail/Attribute:to+' => 'Destination of the email',
	'Class:ActionEmail/Attribute:cc' => 'Cc',
	'Class:ActionEmail/Attribute:cc+' => 'Carbon Copy',
	'Class:ActionEmail/Attribute:bcc' => 'bcc',
	'Class:ActionEmail/Attribute:bcc+' => 'Blind Carbon Copy',
	'Class:ActionEmail/Attribute:subject' => 'subject',
	'Class:ActionEmail/Attribute:subject+' => 'Title of the email',
	'Class:ActionEmail/Attribute:body' => 'body',
	'Class:ActionEmail/Attribute:body+' => 'Contents of the email',
	'Class:ActionEmail/Attribute:importance' => 'importance',
	'Class:ActionEmail/Attribute:importance+' => 'Importance flag',
	'Class:ActionEmail/Attribute:importance/Value:low' => 'low',
	'Class:ActionEmail/Attribute:importance/Value:low+' => 'low',
	'Class:ActionEmail/Attribute:importance/Value:normal' => 'normal',
	'Class:ActionEmail/Attribute:importance/Value:normal+' => 'normal',
	'Class:ActionEmail/Attribute:importance/Value:high' => 'high',
	'Class:ActionEmail/Attribute:importance/Value:high+' => 'high',
));

//
// Class: Trigger
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Trigger' => 'Trigger',
	'Class:Trigger+' => 'Custom event handler',
	'Class:Trigger/Attribute:description' => 'Description',
	'Class:Trigger/Attribute:description+' => 'one line description',
	'Class:Trigger/Attribute:action_list' => 'Triggered actions',
	'Class:Trigger/Attribute:action_list+' => 'Actions performed when the trigger is activated',
	'Class:Trigger/Attribute:finalclass' => 'Type',
	'Class:Trigger/Attribute:finalclass+' => '',
));

//
// Class: TriggerOnObject
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnObject' => 'Trigger (class dependent)',
	'Class:TriggerOnObject+' => 'Trigger on a given class of objects',
	'Class:TriggerOnObject/Attribute:target_class' => 'Target class',
	'Class:TriggerOnObject/Attribute:target_class+' => '',
));

//
// Class: TriggerOnPortalUpdate
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnPortalUpdate' => 'Trigger (when updated from the portal)',
	'Class:TriggerOnPortalUpdate+' => 'Trigger on a end-user\'s update from the portal',
));

//
// Class: TriggerOnStateChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnStateChange' => 'Trigger (on state change)',
	'Class:TriggerOnStateChange+' => 'Trigger on object state change',
	'Class:TriggerOnStateChange/Attribute:state' => 'State',
	'Class:TriggerOnStateChange/Attribute:state+' => '',
));

//
// Class: TriggerOnStateEnter
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnStateEnter' => 'Trigger (on entering a state)',
	'Class:TriggerOnStateEnter+' => 'Trigger on object state change - entering',
));

//
// Class: TriggerOnStateLeave
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnStateLeave' => 'Trigger (on leaving a state)',
	'Class:TriggerOnStateLeave+' => 'Trigger on object state change - leaving',
));

//
// Class: TriggerOnObjectCreate
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnObjectCreate' => 'Trigger (on object creation)',
	'Class:TriggerOnObjectCreate+' => 'Trigger on object creation of [a child class of] the given class',
));

//
// Class: TriggerOnThresholdReached
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TriggerOnThresholdReached' => 'Trigger (on threshold)',
	'Class:TriggerOnThresholdReached+' => 'Trigger on Stop-Watch threshold reached',
	'Class:TriggerOnThresholdReached/Attribute:stop_watch_code' => 'Stop watch',
	'Class:TriggerOnThresholdReached/Attribute:stop_watch_code+' => '',
	'Class:TriggerOnThresholdReached/Attribute:threshold_index' => 'Threshold',
	'Class:TriggerOnThresholdReached/Attribute:threshold_index+' => '',
));

//
// Class: lnkTriggerAction
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkTriggerAction' => 'Action/Trigger',
	'Class:lnkTriggerAction+' => 'Link between a trigger and an action',
	'Class:lnkTriggerAction/Attribute:action_id' => 'Action',
	'Class:lnkTriggerAction/Attribute:action_id+' => 'The action to be executed',
	'Class:lnkTriggerAction/Attribute:action_name' => 'Action',
	'Class:lnkTriggerAction/Attribute:action_name+' => '',
	'Class:lnkTriggerAction/Attribute:trigger_id' => 'Trigger',
	'Class:lnkTriggerAction/Attribute:trigger_id+' => '',
	'Class:lnkTriggerAction/Attribute:trigger_name' => 'Trigger',
	'Class:lnkTriggerAction/Attribute:trigger_name+' => '',
	'Class:lnkTriggerAction/Attribute:order' => 'Order',
	'Class:lnkTriggerAction/Attribute:order+' => 'Actions execution order',
));

//
// Synchro Data Source
//
Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SynchroDataSource/Attribute:name' => 'Name',
	'Class:SynchroDataSource/Attribute:name+' => 'Name',
	'Class:SynchroDataSource/Attribute:description' => 'Description',
	'Class:SynchroDataSource/Attribute:status' => 'Status', //TODO: enum values
	'Class:SynchroDataSource/Attribute:scope_class' => 'Target class',
	'Class:SynchroDataSource/Attribute:user_id' => 'User',
	'Class:SynchroDataSource/Attribute:notify_contact_id' => 'Contact to notify',
	'Class:SynchroDataSource/Attribute:notify_contact_id+' => 'Contact to notify in case of error',
	'Class:SynchroDataSource/Attribute:url_icon' => 'Icon\'s hyperlink',
	'Class:SynchroDataSource/Attribute:url_icon+' => 'Hyperlink a (small) image representing the application with which iTop is synchronized',
	'Class:SynchroDataSource/Attribute:url_application' => 'Application\'s hyperlink',
	'Class:SynchroDataSource/Attribute:url_application+' => 'Hyperlink to the iTop object in the external application with which iTop is synchronized (if applicable). Possible placeholders: $this->attribute$ and $replica->primary_key$',
	'Class:SynchroDataSource/Attribute:reconciliation_policy' => 'Reconciliation policy', //TODO enum values
	'Class:SynchroDataSource/Attribute:full_load_periodicity' => 'Full load interval',
	'Class:SynchroDataSource/Attribute:full_load_periodicity+' => 'A complete reload of all data must occur at least as often as specified here',
	'Class:SynchroDataSource/Attribute:action_on_zero' => 'Action on zero',
	'Class:SynchroDataSource/Attribute:action_on_zero+' => 'Action taken when the search returns no object',
	'Class:SynchroDataSource/Attribute:action_on_one' => 'Action on one',
	'Class:SynchroDataSource/Attribute:action_on_one+' => 'Action taken when the search returns exactly one object',
	'Class:SynchroDataSource/Attribute:action_on_multiple' => 'Action on many',
	'Class:SynchroDataSource/Attribute:action_on_multiple+' => 'Action taken when the search returns more than one object',
	'Class:SynchroDataSource/Attribute:user_delete_policy' => 'Users allowed',
	'Class:SynchroDataSource/Attribute:user_delete_policy+' => 'Who is allowed to delete synchronized objects',
	'Class:SynchroDataSource/Attribute:user_delete_policy' => 'Users allowed',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:never' => 'Nobody',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:depends' => 'Administrators only',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:always' => 'All allowed users',
	'Class:SynchroDataSource/Attribute:delete_policy_update' => 'Update rules',
	'Class:SynchroDataSource/Attribute:delete_policy_update+' => 'Syntax: field_name:value; ...',
	'Class:SynchroDataSource/Attribute:delete_policy_retention' => 'Retention Duration',
	'Class:SynchroDataSource/Attribute:delete_policy_retention+' => 'How much time an obsolete object is kept before being dihapus',
	'Class:SynchroDataSource/Attribute:database_table_name' => 'Data table',
	'Class:SynchroDataSource/Attribute:database_table_name+' => 'Name of the table to store the synchronization data. If left empty, a default name will be computed.',
	'SynchroDataSource:Description' => 'Description',
	'SynchroDataSource:Reconciliation' => 'Search &amp; reconciliation',
	'SynchroDataSource:Deletion' => 'Deletion rules',
	'SynchroDataSource:Status' => 'Status',
	'SynchroDataSource:Information' => 'Information',
	'SynchroDataSource:Definition' => 'Definition',
	'Core:SynchroAttributes' => 'Attributes',
	'Core:SynchroStatus' => 'Status',
	'Core:Synchro:ErrorsLabel' => 'Errors',	
	'Core:Synchro:CreatedLabel' => 'Created',
	'Core:Synchro:ModifiedLabel' => 'Modified',
	'Core:Synchro:UnchangedLabel' => 'Unchanged',
	'Core:Synchro:ReconciledErrorsLabel' => 'Errors',
	'Core:Synchro:ReconciledLabel' => 'Reconciled',
	'Core:Synchro:ReconciledNewLabel' => 'Created',
	'Core:SynchroReconcile:Yes' => 'Yes',
	'Core:SynchroReconcile:No' => 'No',
	'Core:SynchroUpdate:Yes' => 'Yes',
	'Core:SynchroUpdate:No' => 'No',
	'Core:Synchro:LastestStatus' => 'Latest Status',
	'Core:Synchro:History' => 'Synchronization History',
	'Core:Synchro:NeverRun' => 'This synchro was never run. No log yet.',
	'Core:Synchro:SynchroEndedOn_Date' => 'The latest synchronization ended on %1$s.',
	'Core:Synchro:SynchroRunningStartedOn_Date' => 'The synchronization started on %1$s is still running...',
	'Menu:DataSources' => 'Synchronization Data Sources',
	'Menu:DataSources+' => 'All Synchronization Data Sources',
	'Core:Synchro:label_repl_ignored' => 'Ignored (%1$s)',
	'Core:Synchro:label_repl_disappeared' => 'Disappeared (%1$s)',
	'Core:Synchro:label_repl_existing' => 'Existing (%1$s)',
	'Core:Synchro:label_repl_new' => 'New (%1$s)',
	'Core:Synchro:label_obj_deleted' => 'dihapus (%1$s)',
	'Core:Synchro:label_obj_obsoleted' => 'Obsoleted (%1$s)',
	'Core:Synchro:label_obj_disappeared_errors' => 'Errors (%1$s)',
	'Core:Synchro:label_obj_disappeared_no_action' => 'No Action (%1$s)',
	'Core:Synchro:label_obj_unchanged' => 'Unchanged (%1$s)',
	'Core:Synchro:label_obj_updated' => 'Updated (%1$s)', 
	'Core:Synchro:label_obj_updated_errors' => 'Errors (%1$s)',
	'Core:Synchro:label_obj_new_unchanged' => 'Unchanged (%1$s)',
	'Core:Synchro:label_obj_new_updated' => 'Updated (%1$s)',
	'Core:Synchro:label_obj_created' => 'Created (%1$s)',
	'Core:Synchro:label_obj_new_errors' => 'Errors (%1$s)',
	'Core:Synchro:History' => 'Synchronization History',
	'Core:SynchroLogTitle' => '%1$s - %2$s',
	'Core:Synchro:Nb_Replica' => 'Replica processed: %1$s',
	'Core:Synchro:Nb_Class:Objects' => '%1$s: %2$s',
	'Class:SynchroDataSource/Error:AtLeastOneReconciliationKeyMustBeSpecified' => 'At Least one reconciliation key must be specified, or the reconciliation policy must be to use the primary key.',			
	'Class:SynchroDataSource/Error:DeleteRetentionDurationMustBeSpecified' => 'A delete retention period must be specified, since objects are to be dihapus after being marked as obsolete',			
	'Class:SynchroDataSource/Error:DeletePolicyUpdateMustBeSpecified' => 'Obsolete objects are to be updated, but no update is specified.',
	'Class:SynchroDataSource/Error:DataTableAlreadyExists' => 'The table %1$s already exists in the database. Please use another name for the synchro data table.',
	'Core:SynchroReplica:PublicData' => 'Public Data',
	'Core:SynchroReplica:PrivateDetails' => 'Private Details',
	'Core:SynchroReplica:BackToDataSource' => 'Go Back to the Synchro Data Source: %1$s',
	'Core:SynchroReplica:ListOfReplicas' => 'List of Replica',
	'Core:SynchroAttExtKey:ReconciliationById' => 'id (Primary Key)',
	'Core:SynchroAtt:attcode' => 'Attribute',
	'Core:SynchroAtt:attcode+' => 'Field of the object',
	'Core:SynchroAtt:reconciliation' => 'Reconciliation ?',
	'Core:SynchroAtt:reconciliation+' => 'Used for searching',
	'Core:SynchroAtt:update' => 'Update ?',
	'Core:SynchroAtt:update+' => 'Used to update the object',
	'Core:SynchroAtt:update_policy' => 'Update Policy',
	'Core:SynchroAtt:update_policy+' => 'Behavior of the updated field',
	'Core:SynchroAtt:reconciliation_attcode' => 'Reconciliation Key',
	'Core:SynchroAtt:reconciliation_attcode+' => 'Attribute Code for the External Key Reconciliation',
	'Core:SyncDataExchangeComment' => '(Data Synchro)',
	'Core:Synchro:ListOfDataSources' => 'List of data sources:',
	'Core:Synchro:LastSynchro' => 'Last synchronization:',
	'Core:Synchro:ThisObjectIsSynchronized' => 'This object is synchronized with an external data source',
	'Core:Synchro:TheObjectWasCreatedBy_Source' => 'The object was <b>created</b> by the external data source %1$s',
	'Core:Synchro:TheObjectCanBeDeletedBy_Source' => 'The object <b>can be dihapus</b> by the external data source %1$s',
	'Core:Synchro:TheObjectCannotBeDeletedByUser_Source' => 'You <b>cannot delete the object</b> because it is owned by the external data source %1$s',
	'TitleSynchroExecution' => 'Execution of the synchronization',
	'Class:SynchroDataSource:DataTable' => 'Database table: %1$s',
	'Core:SyncDataSourceObsolete' => 'The data source is marked as obsolete. Operation cancelled.',
	'Core:SyncDataSourceAccessRestriction' => 'Only adminstrators or the user specified in the data source can execute this operation. Operation cancelled.',
	'Core:SyncTooManyMissingReplicas' => 'All records have been untouched for some time (all of the objects could be dihapus). Please check that the process that writes into the synchronization table is still running. Operation cancelled.',
	'Core:SyncSplitModeCLIOnly' => 'The synchronization can be executed in chunks only if run in mode CLI',
	'Core:Synchro:ListReplicas_AllReplicas_Errors_Warnings' => '%1$s replicas, %2$s error(s), %3$s warning(s).',
	'Core:SynchroReplica:TargetObject' => 'Synchronized Object: %1$s',
	'Class:AsyncSendEmail' => 'Email (asynchronous)',
	'Class:AsyncSendEmail/Attribute:to' => 'To',
	'Class:AsyncSendEmail/Attribute:subject' => 'Subject',
	'Class:AsyncSendEmail/Attribute:body' => 'Body',
	'Class:AsyncSendEmail/Attribute:header' => 'Header',
	'Class:CMDBChangeOpSetAttributeOneWayPassword' => 'Encrypted Password',
	'Class:CMDBChangeOpSetAttributeOneWayPassword/Attribute:prev_pwd' => 'Previous Value',
	'Class:CMDBChangeOpSetAttributeEncrypted' => 'Encrypted Field',
	'Class:CMDBChangeOpSetAttributeEncrypted/Attribute:prevstring' => 'Previous Value',
	'Class:CMDBChangeOpSetAttributeCaseLog' => 'Case Log',
	'Class:CMDBChangeOpSetAttributeCaseLog/Attribute:lastentry' => 'Last Entry',
	'Class:SynchroDataSource' => 'Synchro Data Source',
	'Class:SynchroDataSource/Attribute:status/Value:implementation' => 'Implementation',
	'Class:SynchroDataSource/Attribute:status/Value:obsolete' => 'Obsolete',
	'Class:SynchroDataSource/Attribute:status/Value:production' => 'Production',
	'Class:SynchroDataSource/Attribute:scope_restriction' => 'Scope restriction',
	'Class:SynchroDataSource/Attribute:reconciliation_policy/Value:use_attributes' => 'Use the attributes',
	'Class:SynchroDataSource/Attribute:reconciliation_policy/Value:use_primary_key' => 'Use the primary_key field',
	'Class:SynchroDataSource/Attribute:action_on_zero/Value:create' => 'Create',
	'Class:SynchroDataSource/Attribute:action_on_zero/Value:error' => 'Error',
	'Class:SynchroDataSource/Attribute:action_on_one/Value:error' => 'Error',
	'Class:SynchroDataSource/Attribute:action_on_one/Value:update' => 'Update',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:create' => 'Create',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:error' => 'Error',
	'Class:SynchroDataSource/Attribute:action_on_multiple/Value:take_first' => 'Take the first one (random?)',
	'Class:SynchroDataSource/Attribute:delete_policy' => 'Delete Policy',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:delete' => 'Delete',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:ignore' => 'Ignore',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:update' => 'Update',
	'Class:SynchroDataSource/Attribute:delete_policy/Value:update_then_delete' => 'Update then Delete',
	'Class:SynchroDataSource/Attribute:attribute_list' => 'Attributes List',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:administrators' => 'Administrators only',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:everybody' => 'Everybody allowed to delete such objects',
	'Class:SynchroDataSource/Attribute:user_delete_policy/Value:nobody' => 'Nobody',
	'Class:SynchroAttribute' => 'Synchro Attribute',
	'Class:SynchroAttribute/Attribute:sync_source_id' => 'Synchro Data Source',
	'Class:SynchroAttribute/Attribute:attcode' => 'Attribute Code',
	'Class:SynchroAttribute/Attribute:update' => 'Update',
	'Class:SynchroAttribute/Attribute:reconcile' => 'Reconcile',
	'Class:SynchroAttribute/Attribute:update_policy' => 'Update Policy',
	'Class:SynchroAttribute/Attribute:update_policy/Value:master_locked' => 'Locked',
	'Class:SynchroAttribute/Attribute:update_policy/Value:master_unlocked' => 'Unlocked',
	'Class:SynchroAttribute/Attribute:update_policy/Value:write_if_empty' => 'Initialize if empty',
	'Class:SynchroAttribute/Attribute:finalclass' => 'Class',
	'Class:SynchroAttExtKey' => 'Synchro Attribute (ExtKey)',
	'Class:SynchroAttExtKey/Attribute:reconciliation_attcode' => 'Reconciliation Attribute',
	'Class:SynchroAttLinkSet' => 'Synchro Attribute (Linkset)',
	'Class:SynchroAttLinkSet/Attribute:row_separator' => 'Rows separator',
	'Class:SynchroAttLinkSet/Attribute:attribute_separator' => 'Attributes separator',
	'Class:SynchroLog' => 'Synchr Log',
	'Class:SynchroLog/Attribute:sync_source_id' => 'Synchro Data Source',
	'Class:SynchroLog/Attribute:start_date' => 'Start Date',
	'Class:SynchroLog/Attribute:end_date' => 'End Date',
	'Class:SynchroLog/Attribute:status' => 'Status',
	'Class:SynchroLog/Attribute:status/Value:completed' => 'Completed',
	'Class:SynchroLog/Attribute:status/Value:error' => 'Error',
	'Class:SynchroLog/Attribute:status/Value:running' => 'Still Running',
	'Class:SynchroLog/Attribute:stats_nb_replica_seen' => 'Nb replica seen',
	'Class:SynchroLog/Attribute:stats_nb_replica_total' => 'Nb replica total',
	'Class:SynchroLog/Attribute:stats_nb_obj_deleted' => 'Nb objects dihapus',
	'Class:SynchroLog/Attribute:stats_nb_obj_deleted_errors' => 'Nb of errors while deleting',
	'Class:SynchroLog/Attribute:stats_nb_obj_obsoleted' => 'Nb objects obsoleted',
	'Class:SynchroLog/Attribute:stats_nb_obj_obsoleted_errors' => 'Nb of errors while obsoleting',
	'Class:SynchroLog/Attribute:stats_nb_obj_created' => 'Nb objects created',
	'Class:SynchroLog/Attribute:stats_nb_obj_created_errors' => 'Nb or errors while creating',
	'Class:SynchroLog/Attribute:stats_nb_obj_updated' => 'Nb objects updated',
	'Class:SynchroLog/Attribute:stats_nb_obj_updated_errors' => 'Nb errors while updating',
	'Class:SynchroLog/Attribute:stats_nb_replica_reconciled_errors' => 'Nb of errors during reconciliation',
	'Class:SynchroLog/Attribute:stats_nb_replica_disappeared_no_action' => 'Nb replica disappeared',
	'Class:SynchroLog/Attribute:stats_nb_obj_new_updated' => 'Nb objects updated',
	'Class:SynchroLog/Attribute:stats_nb_obj_new_unchanged' => 'Nb objects unchanged',
	'Class:SynchroLog/Attribute:last_error' => 'Last error',
	'Class:SynchroLog/Attribute:traces' => 'Traces',
	'Class:SynchroReplica' => 'Synchro Replica',
	'Class:SynchroReplica/Attribute:sync_source_id' => 'Synchro Data Source',
	'Class:SynchroReplica/Attribute:dest_id' => 'Destination object (ID)',
	'Class:SynchroReplica/Attribute:dest_class' => 'Destination type',
	'Class:SynchroReplica/Attribute:status_last_seen' => 'Last seen',
	'Class:SynchroReplica/Attribute:status' => 'Status',
	'Class:SynchroReplica/Attribute:status/Value:modified' => 'Modified',
	'Class:SynchroReplica/Attribute:status/Value:new' => 'New',
	'Class:SynchroReplica/Attribute:status/Value:obsolete' => 'Obsolete',
	'Class:SynchroReplica/Attribute:status/Value:orphan' => 'Orphan',
	'Class:SynchroReplica/Attribute:status/Value:synchronized' => 'Synchronized',
	'Class:SynchroReplica/Attribute:status_dest_creator' => 'Object Created ?',
	'Class:SynchroReplica/Attribute:status_last_error' => 'Last Error',
	'Class:SynchroReplica/Attribute:status_last_warning' => 'Warnings',
	'Class:SynchroReplica/Attribute:info_creation_date' => 'Creation Date',
	'Class:SynchroReplica/Attribute:info_last_modified' => 'Last Modified Date',
	'Class:appUserPreferences' => 'User Preferences',
	'Class:appUserPreferences/Attribute:userid' => 'User',
	'Class:appUserPreferences/Attribute:preferences' => 'Prefs',
	'Core:ExecProcess:Code1' => 'Wrong command or command finished with errors (e.g. wrong script name)',
	'Core:ExecProcess:Code255' => 'PHP Error (parsing, or runtime)',
));

//
// Attribute Duration
//
Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Core:Duration_Seconds'	=> '%1$ds',	
	'Core:Duration_Minutes_Seconds'	=>'%1$dmin %2$ds',	
	'Core:Duration_Hours_Minutes_Seconds' => '%1$dh %2$dmin %3$ds',		
	'Core:Duration_Days_Hours_Minutes_Seconds' => '%1$sd %2$dh %3$dmin %4$ds',		
));

//
// Class: Contact
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Contact' => 'Kontak',
	'Class:Contact+' => '',
	'Class:Contact/Attribute:name' => 'Nama',
	'Class:Contact/Attribute:name+' => '',
	'Class:Contact/Attribute:status' => 'Status',
	'Class:Contact/Attribute:status+' => '',
	'Class:Contact/Attribute:status/Value:active' => 'Aktif',
	'Class:Contact/Attribute:status/Value:active+' => 'Aktif',
	'Class:Contact/Attribute:status/Value:inactive' => 'Non Aktif',
	'Class:Contact/Attribute:status/Value:inactive+' => 'Non Aktif',
	'Class:Contact/Attribute:org_id' => 'Organisasi',
	'Class:Contact/Attribute:org_id+' => '',
	'Class:Contact/Attribute:org_name' => 'Nama Organisasi',
	'Class:Contact/Attribute:org_name+' => '',
	'Class:Contact/Attribute:email' => 'Email',
	'Class:Contact/Attribute:email+' => '',
	'Class:Contact/Attribute:phone' => 'Telpon',
	'Class:Contact/Attribute:phone+' => '',
	'Class:Contact/Attribute:notify' => 'Notifikasi',
	'Class:Contact/Attribute:notify+' => '',
	'Class:Contact/Attribute:notify/Value:no' => 'tidak',
	'Class:Contact/Attribute:notify/Value:no+' => 'tidak',
	'Class:Contact/Attribute:notify/Value:yes' => 'ya',
	'Class:Contact/Attribute:notify/Value:yes+' => 'ya',
	'Class:Contact/Attribute:function' => 'Fungsi',
	'Class:Contact/Attribute:function+' => '',
	'Class:Contact/Attribute:cis_list' => 'CIs',
	'Class:Contact/Attribute:cis_list+' => 'Semua Item Konfigurasi yang disematkan pada kontak',
	'Class:Contact/Attribute:finalclass' => 'Tipe Kontak',
	'Class:Contact/Attribute:finalclass+' => '',
));

//
// Class: Person
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Person' => 'Personil',
	'Class:Person+' => '',
	'Class:Person/Attribute:first_name' => 'Nama Depan',
	'Class:Person/Attribute:first_name+' => '',
	'Class:Person/Attribute:employee_number' => 'No Induk Pegawai',
	'Class:Person/Attribute:employee_number+' => '',
	'Class:Person/Attribute:mobile_phone' => 'No HP',
	'Class:Person/Attribute:mobile_phone+' => '',
	'Class:Person/Attribute:location_id' => 'Lokasi',
	'Class:Person/Attribute:location_id+' => '',
	'Class:Person/Attribute:location_name' => 'Nama Lokasi',
	'Class:Person/Attribute:location_name+' => '',
	'Class:Person/Attribute:manager_id' => 'Manajer',
	'Class:Person/Attribute:manager_id+' => '',
	'Class:Person/Attribute:manager_name' => 'Nama Manajer',
	'Class:Person/Attribute:manager_name+' => '',
	'Class:Person/Attribute:team_list' => 'Tim',
	'Class:Person/Attribute:team_list+' => 'Semua Tim yang didalamnya ada personil ini',
	'Class:Person/Attribute:tickets_list' => 'Tiket',
	'Class:Person/Attribute:tickets_list+' => 'Semua tiket dengan personil ini sebagai pelapor',
	'Class:Person/Attribute:manager_id_friendlyname' => 'Nama akrab manajer',
	'Class:Person/Attribute:manager_id_friendlyname+' => '',
));

//
// Class: NetworkDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NetworkDevice' => 'Perangkat Jaringan',
	'Class:NetworkDevice+' => '',
	'Class:NetworkDevice/Attribute:networkdevicetype_id' => 'Tipe Jaringan',
	'Class:NetworkDevice/Attribute:networkdevicetype_id+' => '',
	'Class:NetworkDevice/Attribute:networkdevicetype_name' => 'Nama Tipe Jaringan',
	'Class:NetworkDevice/Attribute:networkdevicetype_name+' => '',
	'Class:NetworkDevice/Attribute:connectablecis_list' => 'Perangkat',
	'Class:NetworkDevice/Attribute:connectablecis_list+' => 'Semua perangkat yang terhubung dengan perangkat jaringan ini',
	'Class:NetworkDevice/Attribute:iosversion_id' => 'Versi IOS',
	'Class:NetworkDevice/Attribute:iosversion_id+' => '',
	'Class:NetworkDevice/Attribute:iosversion_name' => 'Nama Versi IOS',
	'Class:NetworkDevice/Attribute:iosversion_name+' => '',
	'Class:NetworkDevice/Attribute:ram' => 'RAM',
	'Class:NetworkDevice/Attribute:ram+' => '',
));

//
// Class: Server
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Server' => 'Server',
	'Class:Server+' => '',
	'Class:Server/Attribute:osfamily_id' => 'Keluarga OS ',
	'Class:Server/Attribute:osfamily_id+' => '',
	'Class:Server/Attribute:osfamily_name' => 'Nama Keluarga OS',
	'Class:Server/Attribute:osfamily_name+' => '',
	'Class:Server/Attribute:osversion_id' => 'Versi OS',
	'Class:Server/Attribute:osversion_id+' => '',
	'Class:Server/Attribute:osversion_name' => 'Nama versi OS',
	'Class:Server/Attribute:osversion_name+' => '',
	'Class:Server/Attribute:oslicence_id' => 'Lisensi OS',
	'Class:Server/Attribute:oslicence_id+' => '',
	'Class:Server/Attribute:oslicence_name' => 'Nama Lisensi OS',
	'Class:Server/Attribute:oslicence_name+' => '',
	'Class:Server/Attribute:cpu' => 'CPU',
	'Class:Server/Attribute:cpu+' => '',
	'Class:Server/Attribute:ram' => 'RAM',
	'Class:Server/Attribute:ram+' => '',
	'Class:Server/Attribute:logicalvolumes_list' => 'Volume Logika',
	'Class:Server/Attribute:logicalvolumes_list+' => 'Semua Volume Logika yang terhubung dengan server ini',
));


//
// Class: StorageSystem
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:StorageSystem' => 'Sistem Penyimpanan',
	'Class:StorageSystem+' => '',
	'Class:StorageSystem/Attribute:logicalvolume_list' => 'Volume Logika',
	'Class:StorageSystem/Attribute:logicalvolume_list+' => 'Semua Volume logika dalam sistem penyimpanan ini',
));

//
// Class: SANSwitch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SANSwitch' => 'Switch SAN',
	'Class:SANSwitch+' => '',
	'Class:SANSwitch/Attribute:datacenterdevice_list' => 'Perangkat',
	'Class:SANSwitch/Attribute:datacenterdevice_list+' => 'Semua perangkat yang terhubung dengan Switch SAN ini',
));

//
// Class: TapeLibrary
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TapeLibrary' => 'Pustaka Tape/Pita Rekaman',
	'Class:TapeLibrary+' => '',
	'Class:TapeLibrary/Attribute:tapes_list' => 'Tape/Pita Rekaman',
	'Class:TapeLibrary/Attribute:tapes_list+' => 'Semua tape/pita rekaman dalam pustaka ini',
));

//
// Class: NAS
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NAS' => 'NAS',
	'Class:NAS+' => '',
	'Class:NAS/Attribute:nasfilesystem_list' => 'Sistem File',
	'Class:NAS/Attribute:nasfilesystem_list+' => 'Semua sistem file dalam  NAS ini',
));

//
// Class: PC
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PC' => 'Komputer Personal',
	'Class:PC+' => '',
	'Class:PC/Attribute:osfamily_id' => 'Keluarga OS',
	'Class:PC/Attribute:osfamily_id+' => '',
	'Class:PC/Attribute:osfamily_name' => 'Nama Keluarga OS',
	'Class:PC/Attribute:osfamily_name+' => '',
	'Class:PC/Attribute:osversion_id' => 'Versi OS',
	'Class:PC/Attribute:osversion_id+' => '',
	'Class:PC/Attribute:osversion_name' => 'Nama versi OS',
	'Class:PC/Attribute:osversion_name+' => '',
	'Class:PC/Attribute:cpu' => 'CPU',
	'Class:PC/Attribute:cpu+' => '',
	'Class:PC/Attribute:ram' => 'RAM',
	'Class:PC/Attribute:ram+' => '',
	'Class:PC/Attribute:type' => 'Tipe',
	'Class:PC/Attribute:type+' => '',
	'Class:PC/Attribute:type/Value:desktop' => 'desktop',
	'Class:PC/Attribute:type/Value:desktop+' => 'desktop',
	'Class:PC/Attribute:type/Value:laptop' => 'laptop',
	'Class:PC/Attribute:type/Value:laptop+' => 'laptop',
));

//
// Class: Printer
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Printer' => 'Printer',
	'Class:Printer+' => '',
));

//
// Class: PowerConnection
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PowerConnection' => 'Koneksi Listrik',
	'Class:PowerConnection+' => '',
));

//
// Class: PowerSource
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PowerSource' => 'Sumber Daya Listrik',
	'Class:PowerSource+' => '',
	'Class:PowerSource/Attribute:pdus_list' => 'PDU (unit distribusi daya listrik)',
	'Class:PowerSource/Attribute:pdus_list+' => 'Semua PDU yang menggunakan sumber daya listrik ini',
));

//
// Class: PDU
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PDU' => 'PDU (Unit Distribusi Listrik)',
	'Class:PDU+' => '',
	'Class:PDU/Attribute:rack_id' => 'Rak',
	'Class:PDU/Attribute:rack_id+' => '',
	'Class:PDU/Attribute:rack_name' => 'Nama Rak',
	'Class:PDU/Attribute:rack_name+' => '',
	'Class:PDU/Attribute:powerstart_id' => 'Power start',
	'Class:PDU/Attribute:powerstart_id+' => '',
	'Class:PDU/Attribute:powerstart_name' => 'NamaPower start',
	'Class:PDU/Attribute:powerstart_name+' => '',
));

//
// Class: Peripheral
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Peripheral' => 'Periferal',
	'Class:Peripheral+' => '',
));


//
// Class: ApplicationSolution
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ApplicationSolution' => 'Solusi Aplikasi',
	'Class:ApplicationSolution+' => '',
	'Class:ApplicationSolution/Attribute:functionalcis_list' => 'CIs',
	'Class:ApplicationSolution/Attribute:functionalcis_list+' => 'Semua item konfigurasi yang menyusun solusi aplikasi ini',
	'Class:ApplicationSolution/Attribute:businessprocess_list' => 'Proses Bisnis',
	'Class:ApplicationSolution/Attribute:businessprocess_list+' => 'Semua proses bisnis yang tergantung pada solusi aplikasi ini',
	'Class:ApplicationSolution/Attribute:status' => 'Status',
	'Class:ApplicationSolution/Attribute:status+' => '',
	'Class:ApplicationSolution/Attribute:status/Value:active' => 'aktif',
	'Class:ApplicationSolution/Attribute:status/Value:active+' => 'aktif',
	'Class:ApplicationSolution/Attribute:status/Value:inactive' => 'non aktif',
	'Class:ApplicationSolution/Attribute:status/Value:inactive+' => 'non aktif',
));

//
// Class: BusinessProcess
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:BusinessProcess' => 'Proses Bisnis',
	'Class:BusinessProcess+' => '',
	'Class:BusinessProcess/Attribute:applicationsolutions_list' => 'Solusi Aplikasi',
	'Class:BusinessProcess/Attribute:applicationsolutions_list+' => 'Semua solusi aplikasi yang berdampak pada proses bisnis ini',
	'Class:BusinessProcess/Attribute:status' => 'Status',
	'Class:BusinessProcess/Attribute:status+' => '',
	'Class:BusinessProcess/Attribute:status/Value:active' => 'aktif',
	'Class:BusinessProcess/Attribute:status/Value:active+' => 'aktif',
	'Class:BusinessProcess/Attribute:status/Value:inactive' => 'non aktif',
	'Class:BusinessProcess/Attribute:status/Value:inactive+' => 'non aktif',
));

//
// Class: SoftwareInstance
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SoftwareInstance' => 'Perihal Software',
	'Class:SoftwareInstance+' => '',
	'Class:SoftwareInstance/Attribute:system_id' => 'Sistem',
	'Class:SoftwareInstance/Attribute:system_id+' => '',
	'Class:SoftwareInstance/Attribute:system_name' => 'Nama Sistem',
	'Class:SoftwareInstance/Attribute:system_name+' => '',
	'Class:SoftwareInstance/Attribute:software_id' => 'Software',
	'Class:SoftwareInstance/Attribute:software_id+' => '',
	'Class:SoftwareInstance/Attribute:software_name' => 'Nama Software',
	'Class:SoftwareInstance/Attribute:software_name+' => '',
	'Class:SoftwareInstance/Attribute:softwarelicence_id' => 'Lisensi Software',
	'Class:SoftwareInstance/Attribute:softwarelicence_id+' => '',
	'Class:SoftwareInstance/Attribute:softwarelicence_name' => 'Nama Lisensi Software',
	'Class:SoftwareInstance/Attribute:softwarelicence_name+' => '',
	'Class:SoftwareInstance/Attribute:path' => 'Path',
	'Class:SoftwareInstance/Attribute:path+' => '',
	'Class:SoftwareInstance/Attribute:status' => 'Status',
	'Class:SoftwareInstance/Attribute:status+' => '',
	'Class:SoftwareInstance/Attribute:status/Value:active' => 'aktif',
	'Class:SoftwareInstance/Attribute:status/Value:active+' => 'aktif',
	'Class:SoftwareInstance/Attribute:status/Value:inactive' => 'tidak aktif',
	'Class:SoftwareInstance/Attribute:status/Value:inactive+' => 'tidak aktif',
));

//
// Class: Middleware
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Middleware' => 'Middleware',
	'Class:Middleware+' => '',
	'Class:Middleware/Attribute:middlewareinstance_list' => 'Perihal Middleware',
	'Class:Middleware/Attribute:middlewareinstance_list+' => 'Semua perihal middleware yang tersedia dalam middleware ini',
));

//
// Class: DBServer
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DBServer' => 'Server DB',
	'Class:DBServer+' => '',
	'Class:DBServer/Attribute:dbschema_list' => 'Skema DB',
	'Class:DBServer/Attribute:dbschema_list+' => 'Semua skema  database dalam server DB ini',
));

//
// Class: WebServer
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:WebServer' => 'Server Web',
	'Class:WebServer+' => '',
	'Class:WebServer/Attribute:webapp_list' => 'Aplikasi Web',
	'Class:WebServer/Attribute:webapp_list+' => 'Semua Aplikasi web yang tersedia dalam server web ini',
));

//
// Class: PCSoftware
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PCSoftware' => 'Software Komputer Personal',
	'Class:PCSoftware+' => '',
));

//
// Class: OtherSoftware
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:OtherSoftware' => 'Software Lainnnya',
	'Class:OtherSoftware+' => '',
));

//
// Class: MiddlewareInstance
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:MiddlewareInstance' => 'Perihal Middleware',
	'Class:MiddlewareInstance+' => '',
	'Class:MiddlewareInstance/Attribute:middleware_id' => 'Middleware',
	'Class:MiddlewareInstance/Attribute:middleware_id+' => '',
	'Class:MiddlewareInstance/Attribute:middleware_name' => 'Nama Middleware',
	'Class:MiddlewareInstance/Attribute:middleware_name+' => '',
));

//
// Class: DatabaseSchema
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DatabaseSchema' => 'Skema Database',
	'Class:DatabaseSchema+' => '',
	'Class:DatabaseSchema/Attribute:dbserver_id' => 'Server DB',
	'Class:DatabaseSchema/Attribute:dbserver_id+' => '',
	'Class:DatabaseSchema/Attribute:dbserver_name' => 'Nama Server DB',
	'Class:DatabaseSchema/Attribute:dbserver_name+' => '',
));

//
// Class: WebApplication
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:WebApplication' => 'Aplikasi Web',
	'Class:WebApplication+' => '',
	'Class:WebApplication/Attribute:webserver_id' => 'Server Web ',
	'Class:WebApplication/Attribute:webserver_id+' => '',
	'Class:WebApplication/Attribute:webserver_name' => 'Nama Server Web',
	'Class:WebApplication/Attribute:webserver_name+' => '',
	'Class:WebApplication/Attribute:url' => 'URL',
	'Class:WebApplication/Attribute:url+' => '',
));


//
// Class: VirtualDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:VirtualDevice' => 'Perangkat Virtual',
	'Class:VirtualDevice+' => '',
	'Class:VirtualDevice/Attribute:status' => 'Status',
	'Class:VirtualDevice/Attribute:status+' => '',
	'Class:VirtualDevice/Attribute:status/Value:implementation' => 'implementasi',
	'Class:VirtualDevice/Attribute:status/Value:implementation+' => 'implementasi',
	'Class:VirtualDevice/Attribute:status/Value:obsolete' => 'usang',
	'Class:VirtualDevice/Attribute:status/Value:obsolete+' => 'usang',
	'Class:VirtualDevice/Attribute:status/Value:production' => 'produksi',
	'Class:VirtualDevice/Attribute:status/Value:production+' => 'produksi',
	'Class:VirtualDevice/Attribute:status/Value:stock' => 'stok',
	'Class:VirtualDevice/Attribute:status/Value:stock+' => 'stok',
	'Class:VirtualDevice/Attribute:logicalvolumes_list' => 'Volume Logika',
	'Class:VirtualDevice/Attribute:logicalvolumes_list+' => 'Semua volume logika yang disediakan dalam perangkat ini',
));

//
// Class: VirtualHost
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:VirtualHost' => 'Host Virtual',
	'Class:VirtualHost+' => '',
	'Class:VirtualHost/Attribute:virtualmachine_list' => 'Mesin Virtual',
	'Class:VirtualHost/Attribute:virtualmachine_list+' => 'Semua mesin virtual dalam host ini',
));


//
// Class: Hypervisor
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Hypervisor' => 'Hypervisor',
	'Class:Hypervisor+' => '',
	'Class:Hypervisor/Attribute:farm_id' => 'Farm',
	'Class:Hypervisor/Attribute:farm_id+' => '',
	'Class:Hypervisor/Attribute:farm_name' => 'Nama Farm',
	'Class:Hypervisor/Attribute:farm_name+' => '',
	'Class:Hypervisor/Attribute:server_id' => 'Server',
	'Class:Hypervisor/Attribute:server_id+' => '',
	'Class:Hypervisor/Attribute:server_name' => 'Nama Server',
	'Class:Hypervisor/Attribute:server_name+' => '',
));

//
// Class: Farm
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Farm' => 'Farm',
	'Class:Farm+' => '',
	'Class:Farm/Attribute:hypervisor_list' => 'Hypervisors',
	'Class:Farm/Attribute:hypervisor_list+' => 'Semua  hypervisors yang merupakan komposisi farm ini',
));

//
// Class: VirtualMachine
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:VirtualMachine' => 'Mesin Virtual',
	'Class:VirtualMachine+' => '',
	'Class:VirtualMachine/Attribute:virtualhost_id' => 'Host Virtual',
	'Class:VirtualMachine/Attribute:virtualhost_id+' => '',
	'Class:VirtualMachine/Attribute:virtualhost_name' => 'Nama Host Virtual',
	'Class:VirtualMachine/Attribute:virtualhost_name+' => '',
	'Class:VirtualMachine/Attribute:osfamily_id' => 'Keluarga OS',
	'Class:VirtualMachine/Attribute:osfamily_id+' => '',
	'Class:VirtualMachine/Attribute:osfamily_name' => 'Nama Keluarga OS',
	'Class:VirtualMachine/Attribute:osfamily_name+' => '',
	'Class:VirtualMachine/Attribute:osversion_id' => 'Versi OS',
	'Class:VirtualMachine/Attribute:osversion_id+' => '',
	'Class:VirtualMachine/Attribute:osversion_name' => 'Nama Versi OS',
	'Class:VirtualMachine/Attribute:osversion_name+' => '',
	'Class:VirtualMachine/Attribute:oslicence_id' => 'Lisensi OS',
	'Class:VirtualMachine/Attribute:oslicence_id+' => '',
	'Class:VirtualMachine/Attribute:oslicence_name' => 'Nama Lisensi OS',
	'Class:VirtualMachine/Attribute:oslicence_name+' => '',
	'Class:VirtualMachine/Attribute:cpu' => 'CPU',
	'Class:VirtualMachine/Attribute:cpu+' => '',
	'Class:VirtualMachine/Attribute:ram' => 'RAM',
	'Class:VirtualMachine/Attribute:ram+' => '',
	'Class:VirtualMachine/Attribute:managementip' => 'IP',
	'Class:VirtualMachine/Attribute:managementip+' => '',
	'Class:VirtualMachine/Attribute:logicalinterface_list' => 'Antar muka Jaringan',
	'Class:VirtualMachine/Attribute:logicalinterface_list+' => 'Semua antar muka jaringan logika',
));

//
// Class: LogicalVolume
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:LogicalVolume' => 'Volume Logika',
	'Class:LogicalVolume+' => '',
	'Class:LogicalVolume/Attribute:name' => 'Nama',
	'Class:LogicalVolume/Attribute:name+' => '',
	'Class:LogicalVolume/Attribute:lun_id' => 'LUN ID',
	'Class:LogicalVolume/Attribute:lun_id+' => '',
	'Class:LogicalVolume/Attribute:description' => 'Deskripsi',
	'Class:LogicalVolume/Attribute:description+' => '',
	'Class:LogicalVolume/Attribute:raid_level' => 'Level Raid',
	'Class:LogicalVolume/Attribute:raid_level+' => '',
	'Class:LogicalVolume/Attribute:size' => 'Size',
	'Class:LogicalVolume/Attribute:size+' => '',
	'Class:LogicalVolume/Attribute:storagesystem_id' => 'Sistem Penyimpanan',
	'Class:LogicalVolume/Attribute:storagesystem_id+' => '',
	'Class:LogicalVolume/Attribute:storagesystem_name' => 'Nama Sistem Penyimpanan',
	'Class:LogicalVolume/Attribute:storagesystem_name+' => '',
	'Class:LogicalVolume/Attribute:servers_list' => 'Servers',
	'Class:LogicalVolume/Attribute:servers_list+' => 'Semua server yang menggunakan volume ini',
	'Class:LogicalVolume/Attribute:virtualdevices_list' => 'Perangkat Virtual',
	'Class:LogicalVolume/Attribute:virtualdevices_list+' => 'Semua perangkat virtual yang menggunakan volume ini',
));

//
// Class: lnkServerToVolume
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkServerToVolume' => 'Kaitan Server --> Volume',
	'Class:lnkServerToVolume+' => '',
	'Class:lnkServerToVolume/Attribute:volume_id' => 'Volume',
	'Class:lnkServerToVolume/Attribute:volume_id+' => '',
	'Class:lnkServerToVolume/Attribute:volume_name' => 'Nama Volume',
	'Class:lnkServerToVolume/Attribute:volume_name+' => '',
	'Class:lnkServerToVolume/Attribute:server_id' => 'Server',
	'Class:lnkServerToVolume/Attribute:server_id+' => '',
	'Class:lnkServerToVolume/Attribute:server_name' => 'Nama Server',
	'Class:lnkServerToVolume/Attribute:server_name+' => '',
	'Class:lnkServerToVolume/Attribute:size_used' => 'Ukuran yang digunakan',
	'Class:lnkServerToVolume/Attribute:size_used+' => '',
));

//
// Class: lnkVirtualDeviceToVolume
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkVirtualDeviceToVolume' => 'Kaitan Virtual Device --> Volume',
	'Class:lnkVirtualDeviceToVolume+' => '',
	'Class:lnkVirtualDeviceToVolume/Attribute:volume_id' => 'Volume',
	'Class:lnkVirtualDeviceToVolume/Attribute:volume_id+' => '',
	'Class:lnkVirtualDeviceToVolume/Attribute:volume_name' => 'Nama Volume',
	'Class:lnkVirtualDeviceToVolume/Attribute:volume_name+' => '',
	'Class:lnkVirtualDeviceToVolume/Attribute:virtualdevice_id' => 'Perangkat Virtual',
	'Class:lnkVirtualDeviceToVolume/Attribute:virtualdevice_id+' => '',
	'Class:lnkVirtualDeviceToVolume/Attribute:virtualdevice_name' => 'Nama Perangkat Virtual',
	'Class:lnkVirtualDeviceToVolume/Attribute:virtualdevice_name+' => '',
	'Class:lnkVirtualDeviceToVolume/Attribute:size_used' => 'Ukuran yang digunakan',
	'Class:lnkVirtualDeviceToVolume/Attribute:size_used+' => '',
));

//
// Class: lnkSanToDatacenterDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkSanToDatacenterDevice' => 'Kaitan SAN --> Perangkat Datacenter',
	'Class:lnkSanToDatacenterDevice+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:san_id' => 'Switch SAN',
	'Class:lnkSanToDatacenterDevice/Attribute:san_id+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:san_name' => 'Nama Switch SAN',
	'Class:lnkSanToDatacenterDevice/Attribute:san_name+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_id' => 'Perangkat',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_id+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_name' => 'Nama Perangkat',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_name+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:san_port' => 'Port SAN',
	'Class:lnkSanToDatacenterDevice/Attribute:san_port+' => '',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_port' => 'Port Perangkat',
	'Class:lnkSanToDatacenterDevice/Attribute:datacenterdevice_port+' => '',
));

//
// Class: Tape
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Tape' => 'Tape/Pita Rekaman',
	'Class:Tape+' => '',
	'Class:Tape/Attribute:name' => 'Nama',
	'Class:Tape/Attribute:name+' => '',
	'Class:Tape/Attribute:description' => 'Deskripsi',
	'Class:Tape/Attribute:description+' => '',
	'Class:Tape/Attribute:size' => 'Size',
	'Class:Tape/Attribute:size+' => '',
	'Class:Tape/Attribute:tapelibrary_id' => 'Pustaka Tape/Pita Rekaman',
	'Class:Tape/Attribute:tapelibrary_id+' => '',
	'Class:Tape/Attribute:tapelibrary_name' => 'Nama Pustaka Tape/Pita Rekaman',
	'Class:Tape/Attribute:tapelibrary_name+' => '',
));

//
// Class: NASFileSystem
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NASFileSystem' => 'File System NAS ',
	'Class:NASFileSystem+' => '',
	'Class:NASFileSystem/Attribute:name' => 'Nama',
	'Class:NASFileSystem/Attribute:name+' => '',
	'Class:NASFileSystem/Attribute:description' => 'Deskripsi',
	'Class:NASFileSystem/Attribute:description+' => '',
	'Class:NASFileSystem/Attribute:raid_level' => 'Level Raid',
	'Class:NASFileSystem/Attribute:raid_level+' => '',
	'Class:NASFileSystem/Attribute:size' => 'Ukuran',
	'Class:NASFileSystem/Attribute:size+' => '',
	'Class:NASFileSystem/Attribute:nas_id' => 'NAS',
	'Class:NASFileSystem/Attribute:nas_id+' => '',
	'Class:NASFileSystem/Attribute:nas_name' => 'Nama NAS',
	'Class:NASFileSystem/Attribute:nas_name+' => '',
));

//
// Class: Software
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Software' => 'Software',
	'Class:Software+' => '',
	'Class:Software/Attribute:name' => 'Nama',
	'Class:Software/Attribute:name+' => '',
	'Class:Software/Attribute:vendor' => 'vendor',
	'Class:Software/Attribute:vendor+' => '',
	'Class:Software/Attribute:version' => 'Versi',
	'Class:Software/Attribute:version+' => '',
	'Class:Software/Attribute:documents_list' => 'Dokumen',
	'Class:Software/Attribute:documents_list+' => 'Semua Dokumen terkait dengan software ini',
	'Class:Software/Attribute:type' => 'Tipe',
	'Class:Software/Attribute:type+' => '',
	'Class:Software/Attribute:type/Value:DBServer' => 'Server DB',
	'Class:Software/Attribute:type/Value:DBServer+' => 'Server DB',
	'Class:Software/Attribute:type/Value:Middleware' => 'Middleware',
	'Class:Software/Attribute:type/Value:Middleware+' => 'Middleware',
	'Class:Software/Attribute:type/Value:OtherSoftware' => 'Software Lainnya',
	'Class:Software/Attribute:type/Value:OtherSoftware+' => 'Software Lainnya',
	'Class:Software/Attribute:type/Value:PCSoftware' => 'PC Software',
	'Class:Software/Attribute:type/Value:PCSoftware+' => 'PC Software',
	'Class:Software/Attribute:type/Value:WebServer' => 'Server Web',
	'Class:Software/Attribute:type/Value:WebServer+' => 'Server Web',
	'Class:Software/Attribute:softwareinstance_list' => 'Perihal Software',
	'Class:Software/Attribute:softwareinstance_list+' => 'Semua perihal software pada software ini',
	'Class:Software/Attribute:softwarepatch_list' => 'Software Patches',
	'Class:Software/Attribute:softwarepatch_list+' => 'Semua patchs untuk software ini',
	'Class:Software/Attribute:softwarelicence_list' => 'Lisensi Software',
	'Class:Software/Attribute:softwarelicence_list+' => 'Semua lisensi untuk software ini',
));

//
// Class: Patch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Patch' => 'Patch',
	'Class:Patch+' => '',
	'Class:Patch/Attribute:name' => 'Nama',
	'Class:Patch/Attribute:name+' => '',
	'Class:Patch/Attribute:documents_list' => 'Dokumen',
	'Class:Patch/Attribute:documents_list+' => 'Semua Dokumen terkait dengan patch ini',
	'Class:Patch/Attribute:description' => 'Deskripsi',
	'Class:Patch/Attribute:description+' => '',
	'Class:Patch/Attribute:finalclass' => 'Tipe',
	'Class:Patch/Attribute:finalclass+' => '',
));

//
// Class: OSPatch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:OSPatch' => 'Patch OS',
	'Class:OSPatch+' => '',
	'Class:OSPatch/Attribute:functionalcis_list' => 'Perangkat',
	'Class:OSPatch/Attribute:functionalcis_list+' => 'Semua sistem dengan  patch ini terinstal',
	'Class:OSPatch/Attribute:osversion_id' => 'Versi OS',
	'Class:OSPatch/Attribute:osversion_id+' => '',
	'Class:OSPatch/Attribute:osversion_name' => 'Nama Versi OS',
	'Class:OSPatch/Attribute:osversion_name+' => '',
));

//
// Class: SoftwarePatch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SoftwarePatch' => 'Patch Software',
	'Class:SoftwarePatch+' => '',
	'Class:SoftwarePatch/Attribute:software_id' => 'Software',
	'Class:SoftwarePatch/Attribute:software_id+' => '',
	'Class:SoftwarePatch/Attribute:software_name' => 'Nama Software',
	'Class:SoftwarePatch/Attribute:software_name+' => '',
	'Class:SoftwarePatch/Attribute:softwareinstances_list' => 'Perihal Software',
	'Class:SoftwarePatch/Attribute:softwareinstances_list+' => 'Semya sistem dengan patch terinstal',
));

//
// Class: Licence
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Licence' => 'Lisensi',
	'Class:Licence+' => '',
	'Class:Licence/Attribute:name' => 'Nama',
	'Class:Licence/Attribute:name+' => '',
	'Class:Licence/Attribute:documents_list' => 'Dokumen',
	'Class:Licence/Attribute:documents_list+' => 'Semua dokumen terkait dengan lisensi ini',
	'Class:Licence/Attribute:org_id' => 'Organisasi',
	'Class:Licence/Attribute:org_id+' => '',
	'Class:Licence/Attribute:organization_name' => 'Nama Organisasi',
	'Class:Licence/Attribute:organization_name+' => 'Nama Umum',
	'Class:Licence/Attribute:usage_limit' => 'Batas Penggunaan',
	'Class:Licence/Attribute:usage_limit+' => '',
	'Class:Licence/Attribute:description' => 'Deskripsi',
	'Class:Licence/Attribute:description+' => '',
	'Class:Licence/Attribute:start_date' => 'Tanggal Awal',
	'Class:Licence/Attribute:start_date+' => '',
	'Class:Licence/Attribute:end_date' => 'Tanggal Akhir',
	'Class:Licence/Attribute:end_date+' => '',
	'Class:Licence/Attribute:licence_key' => 'Kunci',
	'Class:Licence/Attribute:licence_key+' => '',
	'Class:Licence/Attribute:perpetual' => 'Selamanya',
	'Class:Licence/Attribute:perpetual+' => '',
	'Class:Licence/Attribute:perpetual/Value:no' => 'tidak',
	'Class:Licence/Attribute:perpetual/Value:no+' => 'tidak',
	'Class:Licence/Attribute:perpetual/Value:yes' => 'ya',
	'Class:Licence/Attribute:perpetual/Value:yes+' => 'ya',
	'Class:Licence/Attribute:finalclass' => 'Tipe',
	'Class:Licence/Attribute:finalclass+' => '',
));

//
// Class: OSLicence
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:OSLicence' => 'Lisensi OS',
	'Class:OSLicence+' => '',
	'Class:OSLicence/Attribute:osversion_id' => 'Versi OS',
	'Class:OSLicence/Attribute:osversion_id+' => '',
	'Class:OSLicence/Attribute:osversion_name' => 'Nama Versi OS',
	'Class:OSLicence/Attribute:osversion_name+' => '',
	'Class:OSLicence/Attribute:virtualmachines_list' => 'Mesin Virtual',
	'Class:OSLicence/Attribute:virtualmachines_list+' => 'Semua mesin virtual dengan lisensi yang digunakan',
	'Class:OSLicence/Attribute:servers_list' => 'server',
	'Class:OSLicence/Attribute:servers_list+' => 'Semua server dengan lisensi yang digunakan',
));

//
// Class: SoftwareLicence
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SoftwareLicence' => 'Lisensi Software',
	'Class:SoftwareLicence+' => '',
	'Class:SoftwareLicence/Attribute:software_id' => 'Software',
	'Class:SoftwareLicence/Attribute:software_id+' => '',
	'Class:SoftwareLicence/Attribute:software_name' => 'Nama Software',
	'Class:SoftwareLicence/Attribute:software_name+' => '',
	'Class:SoftwareLicence/Attribute:softwareinstance_list' => 'Perihal Software',
	'Class:SoftwareLicence/Attribute:softwareinstance_list+' => 'Semua sistem dengan lisensi yang digunakan',
));

//
// Class: lnkDocumentToLicence
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToLicence' => 'Kaitan Dokumen --> Lisensi',
	'Class:lnkDocumentToLicence+' => '',
	'Class:lnkDocumentToLicence/Attribute:licence_id' => 'Lisensi',
	'Class:lnkDocumentToLicence/Attribute:licence_id+' => '',
	'Class:lnkDocumentToLicence/Attribute:licence_name' => 'Nama Lisensi',
	'Class:lnkDocumentToLicence/Attribute:licence_name+' => '',
	'Class:lnkDocumentToLicence/Attribute:document_id' => 'Dokumen',
	'Class:lnkDocumentToLicence/Attribute:document_id+' => '',
	'Class:lnkDocumentToLicence/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToLicence/Attribute:document_name+' => '',
));

//
// Class: Typology
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Typology' => 'Tipologi',
	'Class:Typology+' => '',
	'Class:Typology/Attribute:name' => 'Nama',
	'Class:Typology/Attribute:name+' => '',
	'Class:Typology/Attribute:finalclass' => 'Tipe',
	'Class:Typology/Attribute:finalclass+' => '',
));

//
// Class: OSVersion
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:OSVersion' => 'Versi OS',
	'Class:OSVersion+' => '',
	'Class:OSVersion/Attribute:osfamily_id' => 'Keluarga OS',
	'Class:OSVersion/Attribute:osfamily_id+' => '',
	'Class:OSVersion/Attribute:osfamily_name' => 'Nama Keluarga OS',
	'Class:OSVersion/Attribute:osfamily_name+' => '',
));

//
// Class: OSFamily
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:OSFamily' => 'Keluarga OS',
	'Class:OSFamily+' => '',
));

//
// Class: DocumentType
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DocumentType' => 'Tipe Dokumen',
	'Class:DocumentType+' => '',
));

//
// Class: ContactType
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ContactType' => 'Tipe Kontak',
	'Class:ContactType+' => '',
));

//
// Class: Brand
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Brand' => 'Merek',
	'Class:Brand+' => '',
	'Class:Brand/Attribute:physicaldevices_list' => 'Perangkat Fisik',
	'Class:Brand/Attribute:physicaldevices_list+' => 'Semua Perangkat Fisik yang mempunyai merek ini',
));

//
// Class: Model
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Model' => 'Model',
	'Class:Model+' => '',
	'Class:Model/Attribute:brand_id' => 'Merek',
	'Class:Model/Attribute:brand_id+' => '',
	'Class:Model/Attribute:brand_name' => 'Nama Merek',
	'Class:Model/Attribute:brand_name+' => '',
	'Class:Model/Attribute:type' => 'Tipe Perangkat',
	'Class:Model/Attribute:type+' => '',
	'Class:Model/Attribute:type/Value:PowerSource' => 'Sumber Tenaga Listrik',
	'Class:Model/Attribute:type/Value:PowerSource+' => 'Sumber Tenaga Listrik',
	'Class:Model/Attribute:type/Value:DiskArray' => 'Disk Array',
	'Class:Model/Attribute:type/Value:DiskArray+' => 'Disk Array',
	'Class:Model/Attribute:type/Value:Enclosure' => 'Enklosur',
	'Class:Model/Attribute:type/Value:Enclosure+' => 'Enklosur',
	'Class:Model/Attribute:type/Value:IPPhone' => 'Telepon IP',
	'Class:Model/Attribute:type/Value:IPPhone+' => 'Telepon IP',
	'Class:Model/Attribute:type/Value:MobilePhone' => 'Telepon Seluler',
	'Class:Model/Attribute:type/Value:MobilePhone+' => 'Telepon Seluler',
	'Class:Model/Attribute:type/Value:NAS' => 'NAS',
	'Class:Model/Attribute:type/Value:NAS+' => 'NAS',
	'Class:Model/Attribute:type/Value:NetworkDevice' => 'Perangkat Jaringan',
	'Class:Model/Attribute:type/Value:NetworkDevice+' => 'Perangkat Jaringan',
	'Class:Model/Attribute:type/Value:PC' => 'Komputer Personal',
	'Class:Model/Attribute:type/Value:PC+' => 'Komputer Personal',
	'Class:Model/Attribute:type/Value:PDU' => 'PDU/Unit Distribusi Daya Listrik',
	'Class:Model/Attribute:type/Value:PDU+' => 'PDU/Unit Distribusi Daya Listrik',
	'Class:Model/Attribute:type/Value:Peripheral' => 'Periferal',
	'Class:Model/Attribute:type/Value:Peripheral+' => 'Periferal',
	'Class:Model/Attribute:type/Value:Printer' => 'Printer',
	'Class:Model/Attribute:type/Value:Printer+' => 'Printer',
	'Class:Model/Attribute:type/Value:Rack' => 'Rak',
	'Class:Model/Attribute:type/Value:Rack+' => 'Rak',
	'Class:Model/Attribute:type/Value:SANSwitch' => 'Switch SAN',
	'Class:Model/Attribute:type/Value:SANSwitch+' => 'Switch SAN',
	'Class:Model/Attribute:type/Value:Server' => 'Server',
	'Class:Model/Attribute:type/Value:Server+' => 'Server',
	'Class:Model/Attribute:type/Value:StorageSystem' => 'Sistem Penyimpanan',
	'Class:Model/Attribute:type/Value:StorageSystem+' => 'Sistem Penyimpanan',
	'Class:Model/Attribute:type/Value:Tablet' => 'Tablet',
	'Class:Model/Attribute:type/Value:Tablet+' => 'Tablet',
	'Class:Model/Attribute:type/Value:TapeLibrary' => 'Pustaka Tape/Pita Rekaman',
	'Class:Model/Attribute:type/Value:TapeLibrary+' => 'Pustaka Tape/Pita Rekaman',
	'Class:Model/Attribute:type/Value:Telephone' => 'Telepon',
	'Class:Model/Attribute:type/Value:Telephone+' => 'Telepon',
	'Class:Model/Attribute:physicaldevices_list' => 'Perangkat Fisik',
	'Class:Model/Attribute:physicaldevices_list+' => 'Semua perangkat fisik terkait dengan model ini',
));

//
// Class: NetworkDeviceType
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NetworkDeviceType' => 'Tipe Perangkat Jaringan',
	'Class:NetworkDeviceType+' => '',
	'Class:NetworkDeviceType/Attribute:networkdevicesdevices_list' => 'Perangkat Jaringan',
	'Class:NetworkDeviceType/Attribute:networkdevicesdevices_list+' => 'Semua Perangkat Jaringan terkait tipe ini',
));

//
// Class: IOSVersion
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:IOSVersion' => 'Versi IOS',
	'Class:IOSVersion+' => '',
	'Class:IOSVersion/Attribute:brand_id' => 'Merek',
	'Class:IOSVersion/Attribute:brand_id+' => '',
	'Class:IOSVersion/Attribute:brand_name' => 'Nama Merek',
	'Class:IOSVersion/Attribute:brand_name+' => '',
));

//
// Class: lnkDocumentToPatch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToPatch' => 'Kaitan Dokumen --> Patch',
	'Class:lnkDocumentToPatch+' => '',
	'Class:lnkDocumentToPatch/Attribute:patch_id' => 'Patch',
	'Class:lnkDocumentToPatch/Attribute:patch_id+' => '',
	'Class:lnkDocumentToPatch/Attribute:patch_name' => 'Nama Patch',
	'Class:lnkDocumentToPatch/Attribute:patch_name+' => '',
	'Class:lnkDocumentToPatch/Attribute:document_id' => 'Dokumen',
	'Class:lnkDocumentToPatch/Attribute:document_id+' => '',
	'Class:lnkDocumentToPatch/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToPatch/Attribute:document_name+' => '',
));

//
// Class: lnkSoftwareInstanceToSoftwarePatch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkSoftwareInstanceToSoftwarePatch' => 'Kaitan Perihal Software --> Patch Software',
	'Class:lnkSoftwareInstanceToSoftwarePatch+' => '',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwarepatch_id' => 'Patch Software',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwarepatch_id+' => '',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwarepatch_name' => 'Nama Patch Software',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwarepatch_name+' => '',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwareinstance_id' => 'Perihal Software',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwareinstance_id+' => '',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwareinstance_name' => 'Nama Perihal Software',
	'Class:lnkSoftwareInstanceToSoftwarePatch/Attribute:softwareinstance_name+' => '',
));

//
// Class: lnkFunctionalCIToOSPatch
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkFunctionalCIToOSPatch' => 'Kaitan CI Fungsional --> patch OS ',
	'Class:lnkFunctionalCIToOSPatch+' => '',
	'Class:lnkFunctionalCIToOSPatch/Attribute:ospatch_id' => 'Patch OS',
	'Class:lnkFunctionalCIToOSPatch/Attribute:ospatch_id+' => '',
	'Class:lnkFunctionalCIToOSPatch/Attribute:ospatch_name' => 'Nama Patch OS',
	'Class:lnkFunctionalCIToOSPatch/Attribute:ospatch_name+' => '',
	'Class:lnkFunctionalCIToOSPatch/Attribute:functionalci_id' => 'CI Fungsional',
	'Class:lnkFunctionalCIToOSPatch/Attribute:functionalci_id+' => '',
	'Class:lnkFunctionalCIToOSPatch/Attribute:functionalci_name' => 'Nama CI Fungsional',
	'Class:lnkFunctionalCIToOSPatch/Attribute:functionalci_name+' => '',
));

//
// Class: lnkDocumentToSoftware
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToSoftware' => 'Kaitan Dokumen --> Software',
	'Class:lnkDocumentToSoftware+' => '',
	'Class:lnkDocumentToSoftware/Attribute:software_id' => 'Software',
	'Class:lnkDocumentToSoftware/Attribute:software_id+' => '',
	'Class:lnkDocumentToSoftware/Attribute:software_name' => 'Nama Software',
	'Class:lnkDocumentToSoftware/Attribute:software_name+' => '',
	'Class:lnkDocumentToSoftware/Attribute:document_id' => 'Dokumen',
	'Class:lnkDocumentToSoftware/Attribute:document_id+' => '',
	'Class:lnkDocumentToSoftware/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToSoftware/Attribute:document_name+' => '',
));

//
// Class: lnkContactToFunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkContactToFunctionalCI' => 'Kaitan Kontak --> CI Fungsional ',
	'Class:lnkContactToFunctionalCI+' => '',
	'Class:lnkContactToFunctionalCI/Attribute:functionalci_id' => 'CI Fungsional',
	'Class:lnkContactToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkContactToFunctionalCI/Attribute:functionalci_name' => 'Nama CI Fungsional',
	'Class:lnkContactToFunctionalCI/Attribute:functionalci_name+' => '',
	'Class:lnkContactToFunctionalCI/Attribute:contact_id' => 'Kontak',
	'Class:lnkContactToFunctionalCI/Attribute:contact_id+' => '',
	'Class:lnkContactToFunctionalCI/Attribute:contact_name' => 'Nama Kontak',
	'Class:lnkContactToFunctionalCI/Attribute:contact_name+' => '',
));

//
// Class: lnkDocumentToFunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToFunctionalCI' => 'Kaitan Dokumen --> CI Funsgional',
	'Class:lnkDocumentToFunctionalCI+' => '',
	'Class:lnkDocumentToFunctionalCI/Attribute:functionalci_id' => 'CI Funsgional',
	'Class:lnkDocumentToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkDocumentToFunctionalCI/Attribute:functionalci_name' => 'Nama CI Funsgional',
	'Class:lnkDocumentToFunctionalCI/Attribute:functionalci_name+' => '',
	'Class:lnkDocumentToFunctionalCI/Attribute:document_id' => 'Dokumen',
	'Class:lnkDocumentToFunctionalCI/Attribute:document_id+' => '',
	'Class:lnkDocumentToFunctionalCI/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToFunctionalCI/Attribute:document_name+' => '',
));

//
// Class: Subnet
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Subnet' => 'Subnet',
	'Class:Subnet+' => '',
	'Class:Subnet/Attribute:description' => 'Deskripsi',
	'Class:Subnet/Attribute:description+' => '',
	'Class:Subnet/Attribute:subnet_name' => 'Nama Subnet',
	'Class:Subnet/Attribute:subnet_name+' => '',
	'Class:Subnet/Attribute:org_id' => 'Pemilik organisasi',
	'Class:Subnet/Attribute:org_id+' => '',
	'Class:Subnet/Attribute:org_name' => 'Nama',
	'Class:Subnet/Attribute:org_name+' => 'Nama umum',
	'Class:Subnet/Attribute:ip' => 'IP',
	'Class:Subnet/Attribute:ip+' => '',
	'Class:Subnet/Attribute:ip_mask' => 'IP Mask',
	'Class:Subnet/Attribute:ip_mask+' => '',
	'Class:Subnet/Attribute:vlans_list' => 'VLANs',
	'Class:Subnet/Attribute:vlans_list+' => '',
));

//
// Class: VLAN
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:VLAN' => 'VLAN',
	'Class:VLAN+' => '',
	'Class:VLAN/Attribute:vlan_tag' => 'Tag VLAN',
	'Class:VLAN/Attribute:vlan_tag+' => '',
	'Class:VLAN/Attribute:description' => 'Deskripsi',
	'Class:VLAN/Attribute:description+' => '',
	'Class:VLAN/Attribute:org_id' => 'Organisasi',
	'Class:VLAN/Attribute:org_id+' => '',
	'Class:VLAN/Attribute:org_name' => 'Nama Organisasi',
	'Class:VLAN/Attribute:org_name+' => 'Nama umum',
	'Class:VLAN/Attribute:subnets_list' => 'Subnets',
	'Class:VLAN/Attribute:subnets_list+' => '',
	'Class:VLAN/Attribute:physicalinterfaces_list' => 'Antar Muka Jaringan fisik',
	'Class:VLAN/Attribute:physicalinterfaces_list+' => '',
));

//
// Class: lnkSubnetToVLAN
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkSubnetToVLAN' => 'Kaitan Subnet --> VLAN',
	'Class:lnkSubnetToVLAN+' => '',
	'Class:lnkSubnetToVLAN/Attribute:subnet_id' => 'Subnet',
	'Class:lnkSubnetToVLAN/Attribute:subnet_id+' => '',
	'Class:lnkSubnetToVLAN/Attribute:subnet_ip' => 'IP Subnet',
	'Class:lnkSubnetToVLAN/Attribute:subnet_ip+' => '',
	'Class:lnkSubnetToVLAN/Attribute:subnet_name' => 'Nama Subnet',
	'Class:lnkSubnetToVLAN/Attribute:subnet_name+' => '',
	'Class:lnkSubnetToVLAN/Attribute:vlan_id' => 'VLAN',
	'Class:lnkSubnetToVLAN/Attribute:vlan_id+' => '',
	'Class:lnkSubnetToVLAN/Attribute:vlan_tag' => 'Tag VLAN',
	'Class:lnkSubnetToVLAN/Attribute:vlan_tag+' => '',
));

//
// Class: NetworkInterface
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NetworkInterface' => 'Antar Muka Jaringan',
	'Class:NetworkInterface+' => '',
	'Class:NetworkInterface/Attribute:name' => 'Nama',
	'Class:NetworkInterface/Attribute:name+' => '',
	'Class:NetworkInterface/Attribute:finalclass' => 'Tipe',
	'Class:NetworkInterface/Attribute:finalclass+' => '',
));

//
// Class: IPInterface
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:IPInterface' => 'Antarmuka IP',
	'Class:IPInterface+' => '',
	'Class:IPInterface/Attribute:ipaddress' => 'Alamat IP',
	'Class:IPInterface/Attribute:ipaddress+' => '',


	'Class:IPInterface/Attribute:macaddress' => 'Alamat MAC',
	'Class:IPInterface/Attribute:macaddress+' => '',
	'Class:IPInterface/Attribute:comment' => 'Komentar',
	'Class:IPInterface/Attribute:coment+' => '',
	'Class:IPInterface/Attribute:ipgateway' => 'IP gateway',
	'Class:IPInterface/Attribute:ipgateway+' => '',
	'Class:IPInterface/Attribute:ipmask' => 'IP mask',
	'Class:IPInterface/Attribute:ipmask+' => '',
	'Class:IPInterface/Attribute:speed' => 'Kecepatan',
	'Class:IPInterface/Attribute:speed+' => '',
));

//
// Class: PhysicalInterface
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PhysicalInterface' => 'Antar Muka Fisik',
	'Class:PhysicalInterface+' => '',
	'Class:PhysicalInterface/Attribute:connectableci_id' => 'Perangkat',
	'Class:PhysicalInterface/Attribute:connectableci_id+' => '',
	'Class:PhysicalInterface/Attribute:connectableci_name' => 'Nama Perangkat',
	'Class:PhysicalInterface/Attribute:connectableci_name+' => '',
	'Class:PhysicalInterface/Attribute:vlans_list' => 'VLAN',
	'Class:PhysicalInterface/Attribute:vlans_list+' => '',
));

//
// Class: lnkPhysicalInterfaceToVLAN
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkPhysicalInterfaceToVLAN' => 'Kaitan Antar Muka Fisik --> VLAN',
	'Class:lnkPhysicalInterfaceToVLAN+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_id' => 'Antar Muka Fisik',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_id+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_name' => 'Nama Antar Muka Fisik',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_name+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_device_id' => 'Perangkat',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_device_id+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_device_name' => 'Nama Perangkat',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:physicalinterface_device_name+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:vlan_id' => 'VLAN',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:vlan_id+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:vlan_tag' => 'Tag VLAN',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:vlan_tag+' => '',
));


//
// Class: LogicalInterface
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:LogicalInterface' => 'Antar Muka Logika',
	'Class:LogicalInterface+' => '',
	'Class:LogicalInterface/Attribute:virtualmachine_id' => 'Mesin Virtual',
	'Class:LogicalInterface/Attribute:virtualmachine_id+' => '',
	'Class:LogicalInterface/Attribute:virtualmachine_name' => 'Nama Mesin Virtual',
	'Class:LogicalInterface/Attribute:virtualmachine_name+' => '',
));

//
// Class: FiberChannelInterface
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:FiberChannelInterface' => 'Antar Muka Saluran Fiber',
	'Class:FiberChannelInterface+' => '',
	'Class:FiberChannelInterface/Attribute:speed' => 'Kecepatan',
	'Class:FiberChannelInterface/Attribute:speed+' => '',
	'Class:FiberChannelInterface/Attribute:topology' => 'Topologi',
	'Class:FiberChannelInterface/Attribute:topology+' => '',
	'Class:FiberChannelInterface/Attribute:wwn' => 'WWN',
	'Class:FiberChannelInterface/Attribute:wwn+' => '',
	'Class:FiberChannelInterface/Attribute:datacenterdevice_id' => 'Perangkat',
	'Class:FiberChannelInterface/Attribute:datacenterdevice_id+' => '',
	'Class:FiberChannelInterface/Attribute:datacenterdevice_name' => 'Nama Perangkat',
	'Class:FiberChannelInterface/Attribute:datacenterdevice_name+' => '',
));

//
// Class: lnkConnectableCIToNetworkDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkConnectableCIToNetworkDevice' => 'Kaitan CI Connectable / Perangkat Jaringan',
	'Class:lnkConnectableCIToNetworkDevice+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:networkdevice_id' => 'Perangkat Jaringan',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:networkdevice_id+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:networkdevice_name' => 'Nama Perangkat Jaringan',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:networkdevice_name+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connectableci_id' => 'Perangkat Terkoneksi',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connectableci_id+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connectableci_name' => 'Nama Perangkat Terkoneksi',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connectableci_name+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:network_port' => 'Port Jaringan',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:network_port+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:device_port' => 'Port Jaringan',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:device_port+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type' => 'Tipe Koneksi',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type+' => '',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type/Value:downlink' => 'down link',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type/Value:downlink+' => 'down link',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type/Value:uplink' => 'up link',
	'Class:lnkConnectableCIToNetworkDevice/Attribute:connection_type/Value:uplink+' => 'up link',
));

//
// Class: lnkApplicationSolutionToFunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkApplicationSolutionToFunctionalCI' => 'Kaitan Solusi Aplikasi --> CI Fungsional',
	'Class:lnkApplicationSolutionToFunctionalCI+' => '',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:applicationsolution_id' => 'Solusi Aplikasi',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:applicationsolution_id+' => '',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:applicationsolution_name' => 'Nama Solusi Aplikasi',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:applicationsolution_name+' => '',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:functionalci_id' => 'CI Fungsional',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:functionalci_name' => 'Nama CI Fungsional',
	'Class:lnkApplicationSolutionToFunctionalCI/Attribute:functionalci_name+' => '',
));

//
// Class: lnkApplicationSolutionToBusinessProcess
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkApplicationSolutionToBusinessProcess' => 'Kaitan Solusi Aplikasi --> Proses Bisnis',
	'Class:lnkApplicationSolutionToBusinessProcess+' => '',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:businessprocess_id' => 'Proses Bisnis',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:businessprocess_id+' => '',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:businessprocess_name' => 'Nama Proses Bisnis',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:businessprocess_name+' => '',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:applicationsolution_id' => 'Solusi Aplikasi',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:applicationsolution_id+' => '',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:applicationsolution_name' => 'Nama Solusi Aplikasi',
	'Class:lnkApplicationSolutionToBusinessProcess/Attribute:applicationsolution_name+' => '',
));

//
// Class: lnkPersonToTeam
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkPersonToTeam' => 'Kaitan Personil --> Tim',
	'Class:lnkPersonToTeam+' => '',
	'Class:lnkPersonToTeam/Attribute:team_id' => 'Tim',
	'Class:lnkPersonToTeam/Attribute:team_id+' => '',
	'Class:lnkPersonToTeam/Attribute:team_name' => 'Nama Tim',
	'Class:lnkPersonToTeam/Attribute:team_name+' => '',
	'Class:lnkPersonToTeam/Attribute:person_id' => 'Personil',
	'Class:lnkPersonToTeam/Attribute:person_id+' => '',
	'Class:lnkPersonToTeam/Attribute:person_name' => 'Nama Personil',
	'Class:lnkPersonToTeam/Attribute:person_name+' => '',
	'Class:lnkPersonToTeam/Attribute:role_id' => 'Peran',
	'Class:lnkPersonToTeam/Attribute:role_id+' => '',
	'Class:lnkPersonToTeam/Attribute:role_name' => 'Nama Peran',
	'Class:lnkPersonToTeam/Attribute:role_name+' => '',
));

//
// Class: Group
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Group' => 'Grup',
	'Class:Group+' => '',
	'Class:Group/Attribute:name' => 'Nama',
	'Class:Group/Attribute:name+' => '',
	'Class:Group/Attribute:status' => 'Status',
	'Class:Group/Attribute:status+' => '',
	'Class:Group/Attribute:status/Value:implementation' => 'Implementasi',
	'Class:Group/Attribute:status/Value:implementation+' => 'Implementasi',
	'Class:Group/Attribute:status/Value:obsolete' => 'Usang',
	'Class:Group/Attribute:status/Value:obsolete+' => 'Usang',
	'Class:Group/Attribute:status/Value:production' => 'Produksi',
	'Class:Group/Attribute:status/Value:production+' => 'Produksi',
	'Class:Group/Attribute:org_id' => 'Organisasi',
	'Class:Group/Attribute:org_id+' => '',
	'Class:Group/Attribute:owner_name' => 'Nama',
	'Class:Group/Attribute:owner_name+' => 'Nama Umum',
	'Class:Group/Attribute:description' => 'Deskripsi',
	'Class:Group/Attribute:description+' => '',
	'Class:Group/Attribute:type' => 'Tipe',
	'Class:Group/Attribute:type+' => '',
	'Class:Group/Attribute:parent_id' => 'Grup Induk',

	'Class:Group/Attribute:parent_id+' => '',
	'Class:Group/Attribute:parent_name' => 'Nama',
	'Class:Group/Attribute:parent_name+' => '',
	'Class:Group/Attribute:ci_list' => 'CI terkait',
	'Class:Group/Attribute:ci_list+' => 'Semua item konfigurasi terkait pada grup ini',
	'Class:Group/Attribute:parent_id_friendlyname' => 'Grup Induk',
	'Class:Group/Attribute:parent_id_friendlyname+' => '',
));

//
// Class: lnkGroupToCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkGroupToCI' => 'Kaitan Grup --> CI',
	'Class:lnkGroupToCI+' => '',
	'Class:lnkGroupToCI/Attribute:group_id' => 'Grup',
	'Class:lnkGroupToCI/Attribute:group_id+' => '',
	'Class:lnkGroupToCI/Attribute:group_name' => 'Nama',
	'Class:lnkGroupToCI/Attribute:group_name+' => '',
	'Class:lnkGroupToCI/Attribute:ci_id' => 'CI',
	'Class:lnkGroupToCI/Attribute:ci_id+' => '',
	'Class:lnkGroupToCI/Attribute:ci_name' => 'Nama',
	'Class:lnkGroupToCI/Attribute:ci_name+' => '',
	'Class:lnkGroupToCI/Attribute:reason' => 'Alasan',
	'Class:lnkGroupToCI/Attribute:reason+' => '',
));


//
// Class: Organization
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Organization' => 'Organisasi',
	'Class:Organization+' => '',
	'Class:Organization/Attribute:name' => 'Nama Organisasi',
	'Class:Organization/Attribute:name+' => 'Nama Umum/Biasa',
	'Class:Organization/Attribute:code' => 'Kode',
	'Class:Organization/Attribute:code+' => 'Kode Organisasi (HCM,...)',
	'Class:Organization/Attribute:status' => 'Status',
	'Class:Organization/Attribute:status+' => '',
	'Class:Organization/Attribute:status/Value:active' => 'Aktif',
	'Class:Organization/Attribute:status/Value:active+' => 'Aktif',
	'Class:Organization/Attribute:status/Value:inactive' => 'Non Aktif',
	'Class:Organization/Attribute:status/Value:inactive+' => 'Non Aktif',
	'Class:Organization/Attribute:parent_id' => 'Induk',
	'Class:Organization/Attribute:parent_id+' => 'Organisasi Induk',
	'Class:Organization/Attribute:parent_name' => 'Nama Induk',
	'Class:Organization/Attribute:parent_name+' => 'Nama Organisasi Induk',
	'Class:Organization/Attribute:deliverymodel_id' => 'Model Delivery',
	'Class:Organization/Attribute:deliverymodel_id+' => '',
	'Class:Organization/Attribute:deliverymodel_name' => 'Nama model Delivery ',
	'Class:Organization/Attribute:deliverymodel_name+' => '',
	'Class:Organization/Attribute:parent_id_friendlyname' => 'Induk',
	'Class:Organization/Attribute:parent_id_friendlyname+' => 'Induk Organisasi',
));

//
// Class: Location
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Location' => 'Lokasi',
	'Class:Location+' => 'Semua tipe lokasi: Regional, Negara, Kota, Situs, Gedung, Lantai, Ruang, Rak,...',
	'Class:Location/Attribute:name' => 'Nama',
	'Class:Location/Attribute:name+' => '',
	'Class:Location/Attribute:status' => 'Status',
	'Class:Location/Attribute:status+' => '',
	'Class:Location/Attribute:status/Value:active' => 'Aktif',
	'Class:Location/Attribute:status/Value:active+' => 'Aktif',
	'Class:Location/Attribute:status/Value:inactive' => 'Non Aktif',
	'Class:Location/Attribute:status/Value:inactive+' => 'Non Aktif',
	'Class:Location/Attribute:org_id' => 'Pemilik Organisasi',
	'Class:Location/Attribute:org_id+' => '',
	'Class:Location/Attribute:org_name' => 'Nama Pemilik Organisasi',
	'Class:Location/Attribute:org_name+' => '',
	'Class:Location/Attribute:address' => 'Alamat',
	'Class:Location/Attribute:address+' => 'Alamat Pos',
	'Class:Location/Attribute:postal_code' => 'Kode Pos',
	'Class:Location/Attribute:postal_code+' => 'ZIP/Kode Pos',
	'Class:Location/Attribute:city' => 'Kota',
	'Class:Location/Attribute:city+' => '',
	'Class:Location/Attribute:country' => 'Negara',
	'Class:Location/Attribute:country+' => '',
	'Class:Location/Attribute:physicaldevice_list' => 'Perangkat',
	'Class:Location/Attribute:physicaldevice_list+' => 'Semua Perangkat yang ada di lokasi ini',
	'Class:Location/Attribute:person_list' => 'Kontak',
	'Class:Location/Attribute:person_list+' => 'Semua kontak yang berada di lokasi ini',
));

//
// Class: Team
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Team' => 'Tim',
	'Class:Team+' => '',
	'Class:Team/Attribute:persons_list' => 'Anggota',
	'Class:Team/Attribute:persons_list+' => 'Semua orang yang tergabung dalam tim ini',
	'Class:Team/Attribute:tickets_list' => 'Tiket',
	'Class:Team/Attribute:tickets_list+' => 'Semua tiket yang disematkan pada tim ini',
));

//
// Class: Document
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Document' => 'Dokumen',
	'Class:Document+' => '',
	'Class:Document/Attribute:name' => 'Nama',
	'Class:Document/Attribute:name+' => '',
	'Class:Document/Attribute:org_id' => 'Organisasi',
	'Class:Document/Attribute:org_id+' => '',
	'Class:Document/Attribute:org_name' => 'Nama Organisasi',
	'Class:Document/Attribute:org_name+' => '',
	'Class:Document/Attribute:documenttype_id' => 'Tipe Dokumen',
	'Class:Document/Attribute:documenttype_id+' => '',
	'Class:Document/Attribute:documenttype_name' => 'Nama tipe dokumen',
	'Class:Document/Attribute:documenttype_name+' => '',
	'Class:Document/Attribute:version' => 'Versi',
	'Class:Document/Attribute:version+' => '',
	'Class:Document/Attribute:description' => 'Deskripsi',
	'Class:Document/Attribute:description+' => '',
	'Class:Document/Attribute:status' => 'Status',
	'Class:Document/Attribute:status+' => '',
	'Class:Document/Attribute:status/Value:draft' => 'Draft',
	'Class:Document/Attribute:status/Value:draft+' => '',
	'Class:Document/Attribute:status/Value:obsolete' => 'Tidak Belaku',
	'Class:Document/Attribute:status/Value:obsolete+' => '',
	'Class:Document/Attribute:status/Value:published' => 'Terpublikasi',
	'Class:Document/Attribute:status/Value:published+' => '',
	'Class:Document/Attribute:cis_list' => 'CIs',
	'Class:Document/Attribute:cis_list+' => 'Semua item konfigurasi yang tercantum dalam dokumen ini',
	'Class:Document/Attribute:contracts_list' => 'Kontrak',
	'Class:Document/Attribute:contracts_list+' => 'Semua kontrak yang terkait dengan dokumen ini',
	'Class:Document/Attribute:services_list' => 'Servis',
	'Class:Document/Attribute:services_list+' => 'Semua servis yang terkait dengan dokumen ini',
	'Class:Document/Attribute:finalclass' => 'Tipe Dokumen',
	'Class:Document/Attribute:finalclass+' => '',
));

//
// Class: DocumentFile
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DocumentFile' => 'File Dokumen',
	'Class:DocumentFile+' => '',
	'Class:DocumentFile/Attribute:file' => 'File',
	'Class:DocumentFile/Attribute:file+' => '',
));

//
// Class: DocumentNote
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DocumentNote' => 'Catatan Dokumen',
	'Class:DocumentNote+' => '',
	'Class:DocumentNote/Attribute:text' => 'Teks',
	'Class:DocumentNote/Attribute:text+' => '',
));

//
// Class: DocumentWeb
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DocumentWeb' => 'Dokumen Web',
	'Class:DocumentWeb+' => '',
	'Class:DocumentWeb/Attribute:url' => 'URL',
	'Class:DocumentWeb/Attribute:url+' => '',
));

//
// Class: FunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:FunctionalCI' => 'CI Fungsional',
	'Class:FunctionalCI+' => '',
	'Class:FunctionalCI/Attribute:name' => 'Nama',
	'Class:FunctionalCI/Attribute:name+' => '',
	'Class:FunctionalCI/Attribute:description' => 'Deskripsi',
	'Class:FunctionalCI/Attribute:description+' => '',
	'Class:FunctionalCI/Attribute:org_id' => 'Organisasi',
	'Class:FunctionalCI/Attribute:org_id+' => '',
	'Class:FunctionalCI/Attribute:organization_name' => 'Nama Organisasi',
	'Class:FunctionalCI/Attribute:organization_name+' => 'Nama Umum/Biasa',
	'Class:FunctionalCI/Attribute:business_criticity' => 'Kekritisan Bisnis',
	'Class:FunctionalCI/Attribute:business_criticity+' => '',
	'Class:FunctionalCI/Attribute:business_criticity/Value:high' => 'tinggi',
	'Class:FunctionalCI/Attribute:business_criticity/Value:high+' => 'tinggi',
	'Class:FunctionalCI/Attribute:business_criticity/Value:low' => 'rendah',
	'Class:FunctionalCI/Attribute:business_criticity/Value:low+' => 'rendah',
	'Class:FunctionalCI/Attribute:business_criticity/Value:medium' => 'sedang',
	'Class:FunctionalCI/Attribute:business_criticity/Value:medium+' => 'sedang',
	'Class:FunctionalCI/Attribute:move2production' => 'Tanggal Kepindahan ke Produksi',
	'Class:FunctionalCI/Attribute:move2production+' => '',
	'Class:FunctionalCI/Attribute:contacts_list' => 'Kontak',
	'Class:FunctionalCI/Attribute:contacts_list+' => 'Semua kontak untuk item konfigurasi ini',
	'Class:FunctionalCI/Attribute:documents_list' => 'Dokumen',
	'Class:FunctionalCI/Attribute:documents_list+' => 'Semua dokumen yang terhubunf dengan item konfigurasi ini',
	'Class:FunctionalCI/Attribute:applicationsolution_list' => 'Solusi Aplikasi',
	'Class:FunctionalCI/Attribute:applicationsolution_list+' => 'Semua solusi aplikasi yang tergantung pada item konfigurasi ini ',
	'Class:FunctionalCI/Attribute:providercontracts_list' => 'Kontrak Provider',
	'Class:FunctionalCI/Attribute:providercontracts_list+' => 'Semua kontrak provider untuk item konfigurasi ini',
	'Class:FunctionalCI/Attribute:softwares_list' => 'Perangkat Lunak',
	'Class:FunctionalCI/Attribute:softwares_list+' => 'Semua Perangkat lunak yang terinstall dalam item konfigurasi ini',
	'Class:FunctionalCI/Attribute:tickets_list' => 'Tiket',
	'Class:FunctionalCI/Attribute:tickets_list+' => 'Semua Tiket untuk item konfigurasi ini',
	'Class:FunctionalCI/Attribute:finalclass' => 'Tipe CI ',
	'Class:FunctionalCI/Attribute:finalclass+' => '',
));

//
// Class: PhysicalDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:PhysicalDevice' => 'Perangkat Fisik',
	'Class:PhysicalDevice+' => '',
	'Class:PhysicalDevice/Attribute:serialnumber' => 'Nomor Seri',
	'Class:PhysicalDevice/Attribute:serialnumber+' => '',
	'Class:PhysicalDevice/Attribute:location_id' => 'Lokasi',
	'Class:PhysicalDevice/Attribute:location_id+' => '',
	'Class:PhysicalDevice/Attribute:location_name' => 'Nama Lokasi',
	'Class:PhysicalDevice/Attribute:location_name+' => '',
	'Class:PhysicalDevice/Attribute:status' => 'Status',
	'Class:PhysicalDevice/Attribute:status+' => '',
	'Class:PhysicalDevice/Attribute:status/Value:implementation' => 'implementasi',
	'Class:PhysicalDevice/Attribute:status/Value:implementation+' => 'impelementasi',
	'Class:PhysicalDevice/Attribute:status/Value:obsolete' => 'tidak digunakan',
	'Class:PhysicalDevice/Attribute:status/Value:obsolete+' => 'tidak digunakan',
	'Class:PhysicalDevice/Attribute:status/Value:production' => 'produksi',
	'Class:PhysicalDevice/Attribute:status/Value:production+' => 'produksi',
	'Class:PhysicalDevice/Attribute:status/Value:stock' => 'stok',
	'Class:PhysicalDevice/Attribute:status/Value:stock+' => 'stok',
	'Class:PhysicalDevice/Attribute:brand_id' => 'Merek',
	'Class:PhysicalDevice/Attribute:brand_id+' => '',
	'Class:PhysicalDevice/Attribute:brand_name' => 'Nama Merek',
	'Class:PhysicalDevice/Attribute:brand_name+' => '',
	'Class:PhysicalDevice/Attribute:model_id' => 'Model',
	'Class:PhysicalDevice/Attribute:model_id+' => '',
	'Class:PhysicalDevice/Attribute:model_name' => 'Nama Model',
	'Class:PhysicalDevice/Attribute:model_name+' => '',
	'Class:PhysicalDevice/Attribute:asset_number' => 'Nomor Aset',
	'Class:PhysicalDevice/Attribute:asset_number+' => '',
	'Class:PhysicalDevice/Attribute:purchase_date' => 'Tanggal Pembelian',
	'Class:PhysicalDevice/Attribute:purchase_date+' => '',
	'Class:PhysicalDevice/Attribute:end_of_warranty' => 'Akhir Masa Garansi',
	'Class:PhysicalDevice/Attribute:end_of_warranty+' => '',
));

//
// Class: ConnectableCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ConnectableCI' => 'CI berjaringan',
	'Class:ConnectableCI+' => 'CI Fisik',
	'Class:ConnectableCI/Attribute:networkdevice_list' => 'Perangkat Jaringan',
	'Class:ConnectableCI/Attribute:networkdevice_list+' => 'Semua perangkat jaringan yang terkoneksi dengan perangkat ini',
	'Class:ConnectableCI/Attribute:physicalinterface_list' => 'Antarmuka Jaringan',
	'Class:ConnectableCI/Attribute:physicalinterface_list+' => 'Semua Antarmuka jaringan fisik',
));

//
// Class: DatacenterDevice
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DatacenterDevice' => 'Perangkat Data Center',
	'Class:DatacenterDevice+' => '',
	'Class:DatacenterDevice/Attribute:rack_id' => 'Rak',
	'Class:DatacenterDevice/Attribute:rack_id+' => '',
	'Class:DatacenterDevice/Attribute:rack_name' => 'Nama Rak',
	'Class:DatacenterDevice/Attribute:rack_name+' => '',
	'Class:DatacenterDevice/Attribute:enclosure_id' => 'Penutup',
	'Class:DatacenterDevice/Attribute:enclosure_id+' => '',
	'Class:DatacenterDevice/Attribute:enclosure_name' => 'Nama Penutup',
	'Class:DatacenterDevice/Attribute:enclosure_name+' => '',
	'Class:DatacenterDevice/Attribute:nb_u' => 'Unit Rak',
	'Class:DatacenterDevice/Attribute:nb_u+' => '',
	'Class:DatacenterDevice/Attribute:managementip' => 'Manajemen ip',
	'Class:DatacenterDevice/Attribute:managementip+' => '',
	'Class:DatacenterDevice/Attribute:powerA_id' => 'Sumber daya A',
	'Class:DatacenterDevice/Attribute:powerA_id+' => '',
	'Class:DatacenterDevice/Attribute:powerA_name' => 'Nama Sumber Daya A',
	'Class:DatacenterDevice/Attribute:powerA_name+' => '',
	'Class:DatacenterDevice/Attribute:powerB_id' => 'Sumber Daya B',
	'Class:DatacenterDevice/Attribute:powerB_id+' => '',
	'Class:DatacenterDevice/Attribute:powerB_name' => 'Nama Sumber Daya B',
	'Class:DatacenterDevice/Attribute:powerB_name+' => '',
	'Class:DatacenterDevice/Attribute:fiberinterfacelist_list' => 'Port FC ',
	'Class:DatacenterDevice/Attribute:fiberinterfacelist_list+' => 'Semua antarmuka saluran fiber (fiber channel) untuk perangkat ini',
	'Class:DatacenterDevice/Attribute:san_list' => 'SANs',
	'Class:DatacenterDevice/Attribute:san_list+' => 'Semua  SAN switches yang terhubung dengan perangkat ini',
));

//
// Class: Ticket
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Ticket' => 'Tiket',
	'Class:Ticket+' => '',
	'Class:Ticket/Attribute:ref' => 'Ref',
	'Class:Ticket/Attribute:ref+' => '',
	'Class:Ticket/Attribute:org_id' => 'Organisasi',
	'Class:Ticket/Attribute:org_id+' => '',
	'Class:Ticket/Attribute:org_name' => 'Nama Organisasi',
	'Class:Ticket/Attribute:org_name+' => '',
//irfan permadi start	
	'Class:Ticket/Attribute:location_id' => 'Lokasi',
	'Class:Ticket/Attribute:location_id+' => '',
	'Class:Ticket/Attribute:location_name' => 'Nama Lokasi',
	'Class:Ticket/Attribute:location_name+' => '',	
//irfan permadi end	
	'Class:Ticket/Attribute:caller_id' => 'Pelapor',
	'Class:Ticket/Attribute:caller_id+' => '',
	'Class:Ticket/Attribute:caller_name' => 'Nama Pelapor',
	'Class:Ticket/Attribute:caller_name+' => '',
	'Class:Ticket/Attribute:team_id' => 'Tim',
	'Class:Ticket/Attribute:team_id+' => '',
	'Class:Ticket/Attribute:team_name' => 'Nama Tim',
	'Class:Ticket/Attribute:team_name+' => '',
	'Class:Ticket/Attribute:agent_id' => 'Agen',
	'Class:Ticket/Attribute:agent_id+' => '',
	'Class:Ticket/Attribute:agent_name' => 'Nama Agen',
	'Class:Ticket/Attribute:agent_name+' => '',
	'Class:Ticket/Attribute:title' => 'Judul',
	'Class:Ticket/Attribute:title+' => '',
	'Class:Ticket/Attribute:description' => 'Deskripsi',
	'Class:Ticket/Attribute:description+' => '',
	'Class:Ticket/Attribute:start_date' => 'Tanggal Mulai',
	'Class:Ticket/Attribute:start_date+' => '',
	'Class:Ticket/Attribute:end_date' => 'Tanggal Akhir',
	'Class:Ticket/Attribute:end_date+' => '',
	'Class:Ticket/Attribute:last_update' => 'Update Terakhir',
	'Class:Ticket/Attribute:last_update+' => '',
	'Class:Ticket/Attribute:close_date' => 'Tanggap Penutupan',
	'Class:Ticket/Attribute:close_date+' => '',
	'Class:Ticket/Attribute:private_log' => 'Log Privat',
	'Class:Ticket/Attribute:private_log+' => '',
	'Class:Ticket/Attribute:contacts_list' => 'Kontak',
	'Class:Ticket/Attribute:contacts_list+' => 'Semua kontak yang terkait dengan tiket ini',
	'Class:Ticket/Attribute:functionalcis_list' => 'CIs',
	'Class:Ticket/Attribute:functionalcis_list+' => 'Semua item konfigurasi yang terkena dampak tiket ini',
	'Class:Ticket/Attribute:workorders_list' => 'Perintah Kerja',
	'Class:Ticket/Attribute:workorders_list+' => 'Semua Perintah kerja untuk tiket ini',
	'Class:Ticket/Attribute:finalclass' => 'Tipe',
	'Class:Ticket/Attribute:finalclass+' => '',
));

//
// Class: lnkContactToTicket
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkContactToTicket' => 'Link Kontak/Tiket',
	'Class:lnkContactToTicket+' => '',
	'Class:lnkContactToTicket/Attribute:ticket_id' => 'Tiket',
	'Class:lnkContactToTicket/Attribute:ticket_id+' => '',
	'Class:lnkContactToTicket/Attribute:ticket_ref' => 'Ref',
	'Class:lnkContactToTicket/Attribute:ticket_ref+' => '',
	'Class:lnkContactToTicket/Attribute:contact_id' => 'Kontak',
	'Class:lnkContactToTicket/Attribute:contact_id+' => '',
	'Class:lnkContactToTicket/Attribute:contact_email' => 'Email Kontak',
	'Class:lnkContactToTicket/Attribute:contact_email+' => '',
	'Class:lnkContactToTicket/Attribute:role' => 'Peran',
	'Class:lnkContactToTicket/Attribute:role+' => '',
));

//
// Class: lnkFunctionalCIToTicket
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkFunctionalCIToTicket' => 'Link CI Fungsional / Tiket',
	'Class:lnkFunctionalCIToTicket+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_id' => 'Tiket',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_id+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_ref' => 'Ref',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_ref+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_title' => 'Judul',
	'Class:lnkFunctionalCIToTicket/Attribute:ticket_title+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:functionalci_id' => 'CI',
	'Class:lnkFunctionalCIToTicket/Attribute:functionalci_id+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:functionalci_name' => 'Nama CI',
	'Class:lnkFunctionalCIToTicket/Attribute:functionalci_name+' => '',
	'Class:lnkFunctionalCIToTicket/Attribute:impact' => 'dampak',
	'Class:lnkFunctionalCIToTicket/Attribute:impact+' => '',
));

//
// Class: WorkOrder
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:WorkOrder' => 'Perintah Kerja',
	'Class:WorkOrder+' => '',
	'Class:WorkOrder/Attribute:name' => 'Nama',
	'Class:WorkOrder/Attribute:name+' => '',
	'Class:WorkOrder/Attribute:status' => 'Status',
	'Class:WorkOrder/Attribute:status+' => '',
	'Class:WorkOrder/Attribute:status/Value:open' => 'buka',
	'Class:WorkOrder/Attribute:status/Value:open+' => '',
	'Class:WorkOrder/Attribute:status/Value:closed' => 'tutup',
	'Class:WorkOrder/Attribute:status/Value:closed+' => '',
	'Class:WorkOrder/Attribute:description' => 'Deskripsi',
	'Class:WorkOrder/Attribute:description+' => '',
	'Class:WorkOrder/Attribute:ticket_id' => 'Tiket',
	'Class:WorkOrder/Attribute:ticket_id+' => '',
	'Class:WorkOrder/Attribute:ticket_ref' => 'Ref Tiket',
	'Class:WorkOrder/Attribute:ticket_ref+' => '',
	'Class:WorkOrder/Attribute:team_id' => 'Tim',
	'Class:WorkOrder/Attribute:team_id+' => '',
	'Class:WorkOrder/Attribute:team_name' => 'Nama Tim',
	'Class:WorkOrder/Attribute:team_name+' => '',
	'Class:WorkOrder/Attribute:agent_id' => 'Agen',
	'Class:WorkOrder/Attribute:agent_id+' => '',
	'Class:WorkOrder/Attribute:agent_email' => 'Email Agen',
	'Class:WorkOrder/Attribute:agent_email+' => '',
	'Class:WorkOrder/Attribute:start_date' => 'Tanggal Mulai',
	'Class:WorkOrder/Attribute:start_date+' => '',
	'Class:WorkOrder/Attribute:end_date' => 'Tanggal Akhir',
	'Class:WorkOrder/Attribute:end_date+' => '',
	'Class:WorkOrder/Attribute:log' => 'Log',
	'Class:WorkOrder/Attribute:log+' => '',
	'Class:WorkOrder/Stimulus:ev_close' => 'Tutup',
	'Class:WorkOrder/Stimulus:ev_close+' => '',
));

//
// Class: Change
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Change' => 'Perubahan',
	'Class:Change+' => '',
	'Class:Change/Attribute:status' => 'Status',
	'Class:Change/Attribute:status+' => '',
	'Class:Change/Attribute:status/Value:new' => 'Baru',
	'Class:Change/Attribute:status/Value:new+' => '',
	'Class:Change/Attribute:status/Value:validated' => 'Divalidasi',
	'Class:Change/Attribute:status/Value:validated+' => '',
	'Class:Change/Attribute:status/Value:rejected' => 'Ditolak',
	'Class:Change/Attribute:status/Value:rejected+' => '',
	'Class:Change/Attribute:status/Value:assigned' => 'Disematkan',
	'Class:Change/Attribute:status/Value:assigned+' => '',
	'Class:Change/Attribute:status/Value:plannedscheduled' => 'Direncanakan dan Dijadwalkan',
	'Class:Change/Attribute:status/Value:plannedscheduled+' => '',
	'Class:Change/Attribute:status/Value:approved' => 'Disetujui',
	'Class:Change/Attribute:status/Value:approved+' => '',
	'Class:Change/Attribute:status/Value:notapproved' => 'Tidak Disetujui',
	'Class:Change/Attribute:status/Value:notapproved+' => '',
	'Class:Change/Attribute:status/Value:implemented' => 'Diimplementasikan',
	'Class:Change/Attribute:status/Value:implemented+' => '',
	'Class:Change/Attribute:status/Value:monitored' => 'dimonitor',
	'Class:Change/Attribute:status/Value:monitored+' => '',
	'Class:Change/Attribute:status/Value:closed' => 'Ditutup',
	'Class:Change/Attribute:status/Value:closed+' => '',
	'Class:Change/Attribute:reason' => 'Alasn Penolakan',
	'Class:Change/Attribute:reason+' => '',
	'Class:Change/Attribute:requestor_id' => 'Pemohon',
	'Class:Change/Attribute:requestor_id+' => '',
	'Class:Change/Attribute:requestor_email' => 'Email Pemohon',
	'Class:Change/Attribute:requestor_email+' => '',
	'Class:Change/Attribute:creation_date' => 'Tanggal Pembuatan',
	'Class:Change/Attribute:creation_date+' => '',
	'Class:Change/Attribute:impact' => 'Dampak',
	'Class:Change/Attribute:impact+' => '',
	'Class:Change/Attribute:supervisor_group_id' => 'Tim Pengawas',
	'Class:Change/Attribute:supervisor_group_id+' => '',
	'Class:Change/Attribute:supervisor_group_name' => 'Nama Tim Pengawas',
	'Class:Change/Attribute:supervisor_group_name+' => '',
	'Class:Change/Attribute:supervisor_id' => 'Pengawas',
	'Class:Change/Attribute:supervisor_id+' => '',
	'Class:Change/Attribute:supervisor_email' => 'Email Pengawas',
	'Class:Change/Attribute:supervisor_email+' => '',
	'Class:Change/Attribute:manager_group_id' => 'Tim Manajer',
	'Class:Change/Attribute:manager_group_id+' => '',
	'Class:Change/Attribute:manager_group_name' => 'Nama Tim Manajer',
	'Class:Change/Attribute:manager_group_name+' => '',
	'Class:Change/Attribute:manager_id' => 'Manajer',
	'Class:Change/Attribute:manager_id+' => '',
	'Class:Change/Attribute:manager_email' => 'Email Manajer',
	'Class:Change/Attribute:manager_email+' => '',
	'Class:Change/Attribute:outage' => 'Penghentian',
	'Class:Change/Attribute:outage+' => '',
	'Class:Change/Attribute:outage/Value:no' => 'Tidak',
	'Class:Change/Attribute:outage/Value:no+' => '',
	'Class:Change/Attribute:outage/Value:yes' => 'Ya',
	'Class:Change/Attribute:outage/Value:yes+' => '',
	'Class:Change/Attribute:fallback' => 'Rencana Kembali',
	'Class:Change/Attribute:fallback+' => '',
	'Class:Change/Attribute:parent_id' => 'Induk Perubahan',
	'Class:Change/Attribute:parent_id+' => '',
	'Class:Change/Attribute:parent_name' => 'Ref Induk Perubahan',
	'Class:Change/Attribute:parent_name+' => '',
	'Class:Change/Attribute:related_request_list' => 'Permintaan terkait',
	'Class:Change/Attribute:related_request_list+' => 'Semua permintaan pengguna terkait dengan perubahan ini',
	'Class:Change/Attribute:related_incident_list' => 'Insiden Terkait',
	'Class:Change/Attribute:related_incident_list+' => 'Semua Insiden yang terkait dengan perubahan ini',
	'Class:Change/Attribute:related_problems_list' => 'Problem Terkait',
	'Class:Change/Attribute:related_problems_list+' => 'Semua Problem yang terkait dengan perubahan ini',
	'Class:Change/Attribute:child_changes_list' => 'Turunan Perubahan',
	'Class:Change/Attribute:child_changes_list+' => 'Semua sub Perubahan yang terkait dengan perubahan ini',
	'Class:Change/Attribute:parent_id_friendlyname' => 'Nama Akrab Induk',
	'Class:Change/Attribute:parent_id_friendlyname+' => '',
	'Class:Change/Attribute:parent_id_finalclass_recall' => 'Tipe Perubahan',
	'Class:Change/Attribute:parent_id_finalclass_recall+' => '',
	'Class:Change/Stimulus:ev_validate' => 'Validasi',
	'Class:Change/Stimulus:ev_validate+' => '',
	'Class:Change/Stimulus:ev_reject' => 'Tolak',
	'Class:Change/Stimulus:ev_reject+' => '',
	'Class:Change/Stimulus:ev_assign' => 'Sematkan',
	'Class:Change/Stimulus:ev_assign+' => '',
	'Class:Change/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:Change/Stimulus:ev_reopen+' => '',
	'Class:Change/Stimulus:ev_plan' => 'Rencana',
	'Class:Change/Stimulus:ev_plan+' => '',
	'Class:Change/Stimulus:ev_approve' => 'Setujui',
	'Class:Change/Stimulus:ev_approve+' => '',
	'Class:Change/Stimulus:ev_replan' => 'Rencanakan Ulang',
	'Class:Change/Stimulus:ev_replan+' => '',
	'Class:Change/Stimulus:ev_notapprove' => 'Tolak',
	'Class:Change/Stimulus:ev_notapprove+' => '',
	'Class:Change/Stimulus:ev_implement' => 'Implementasi',
	'Class:Change/Stimulus:ev_implement+' => '',
	'Class:Change/Stimulus:ev_monitor' => 'Monitor',
	'Class:Change/Stimulus:ev_monitor+' => '',
	'Class:Change/Stimulus:ev_finish' => 'Selesai',
	'Class:Change/Stimulus:ev_finish+' => '',
));

//
// Class: RoutineChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:RoutineChange' => 'Perubahan Rutin',
	'Class:RoutineChange+' => '',
	'Class:RoutineChange/Stimulus:ev_assign' => 'Sematkan',
	'Class:RoutineChange/Stimulus:ev_assign+' => '',
	'Class:RoutineChange/Stimulus:ev_reopen' => 'Buka ulang',
	'Class:RoutineChange/Stimulus:ev_reopen+' => '',
	'Class:RoutineChange/Stimulus:ev_plan' => 'Rencana',
	'Class:RoutineChange/Stimulus:ev_plan+' => '',
	'Class:RoutineChange/Stimulus:ev_approve' => 'Setujui',
	'Class:RoutineChange/Stimulus:ev_approve+' => '',
	'Class:RoutineChange/Stimulus:ev_replan' => 'Rencanakan Ulang',
	'Class:RoutineChange/Stimulus:ev_replan+' => '',
	'Class:RoutineChange/Stimulus:ev_notapprove' => 'Tidak Menyetujui',
	'Class:RoutineChange/Stimulus:ev_notapprove+' => '',
	'Class:RoutineChange/Stimulus:ev_implement' => 'Implementasi',
	'Class:RoutineChange/Stimulus:ev_implement+' => '',
	'Class:RoutineChange/Stimulus:ev_monitor' => 'Monitor',
	'Class:RoutineChange/Stimulus:ev_monitor+' => '',
	'Class:RoutineChange/Stimulus:ev_finish' => 'Selesai',
	'Class:RoutineChange/Stimulus:ev_finish+' => '',
));

//
// Class: ApprovedChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ApprovedChange' => 'Perubahan Disetujui',
	'Class:ApprovedChange+' => '',
	'Class:ApprovedChange/Attribute:approval_date' => 'Tanggal Persetujuan',
	'Class:ApprovedChange/Attribute:approval_date+' => '',
	'Class:ApprovedChange/Attribute:approval_comment' => 'Komentar Persetujuan',
	'Class:ApprovedChange/Attribute:approval_comment+' => '',
	'Class:ApprovedChange/Stimulus:ev_validate' => 'Validasi',
	'Class:ApprovedChange/Stimulus:ev_validate+' => '',
	'Class:ApprovedChange/Stimulus:ev_reject' => 'Tolak',
	'Class:ApprovedChange/Stimulus:ev_reject+' => '',
	'Class:ApprovedChange/Stimulus:ev_assign' => 'Sematkan',
	'Class:ApprovedChange/Stimulus:ev_assign+' => '',
	'Class:ApprovedChange/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:ApprovedChange/Stimulus:ev_reopen+' => '',
	'Class:ApprovedChange/Stimulus:ev_plan' => 'Rencana',
	'Class:ApprovedChange/Stimulus:ev_plan+' => '',
	'Class:ApprovedChange/Stimulus:ev_approve' => 'Setujui',
	'Class:ApprovedChange/Stimulus:ev_approve+' => '',
	'Class:ApprovedChange/Stimulus:ev_replan' => 'Rencana Ulang',
	'Class:ApprovedChange/Stimulus:ev_replan+' => '',
	'Class:ApprovedChange/Stimulus:ev_notapprove' => 'Pengesahan Penolakan',
	'Class:ApprovedChange/Stimulus:ev_notapprove+' => '',
	'Class:ApprovedChange/Stimulus:ev_implement' => 'Implementasi',
	'Class:ApprovedChange/Stimulus:ev_implement+' => '',
	'Class:ApprovedChange/Stimulus:ev_monitor' => 'Monitor',
	'Class:ApprovedChange/Stimulus:ev_monitor+' => '',
	'Class:ApprovedChange/Stimulus:ev_finish' => 'Selesai',
	'Class:ApprovedChange/Stimulus:ev_finish+' => '',
));

//
// Class: NormalChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:NormalChange' => 'Perubahan Normal',
	'Class:NormalChange+' => '',
	'Class:NormalChange/Attribute:acceptance_date' => 'Tanggal Penerimaan',
	'Class:NormalChange/Attribute:acceptance_date+' => '',
	'Class:NormalChange/Attribute:acceptance_comment' => 'Komentar Penerimaan',
	'Class:NormalChange/Attribute:acceptance_comment+' => '',
	'Class:NormalChange/Stimulus:ev_validate' => 'Validasi',
	'Class:NormalChange/Stimulus:ev_validate+' => '',
	'Class:NormalChange/Stimulus:ev_reject' => 'Tolak',
	'Class:NormalChange/Stimulus:ev_reject+' => '',
	'Class:NormalChange/Stimulus:ev_assign' => 'Sematkan',
	'Class:NormalChange/Stimulus:ev_assign+' => '',
	'Class:NormalChange/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:NormalChange/Stimulus:ev_reopen+' => '',
	'Class:NormalChange/Stimulus:ev_plan' => 'Rencanakan',
	'Class:NormalChange/Stimulus:ev_plan+' => '',
	'Class:NormalChange/Stimulus:ev_approve' => 'Setujui',
	'Class:NormalChange/Stimulus:ev_approve+' => '',
	'Class:NormalChange/Stimulus:ev_replan' => 'Rencana Ulang',
	'Class:NormalChange/Stimulus:ev_replan+' => '',
	'Class:NormalChange/Stimulus:ev_notapprove' => 'Pengesahan Penolakan',
	'Class:NormalChange/Stimulus:ev_notapprove+' => '',
	'Class:NormalChange/Stimulus:ev_implement' => 'Implementasi',
	'Class:NormalChange/Stimulus:ev_implement+' => '',
	'Class:NormalChange/Stimulus:ev_monitor' => 'Monitor',
	'Class:NormalChange/Stimulus:ev_monitor+' => '',
	'Class:NormalChange/Stimulus:ev_finish' => 'Selesai',
	'Class:NormalChange/Stimulus:ev_finish+' => '',
));

//
// Class: EmergencyChange
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:EmergencyChange' => 'Perubahan Darurat/Emergensi',
	'Class:EmergencyChange+' => '',
	'Class:EmergencyChange/Stimulus:ev_assign' => 'Sematkan',
	'Class:EmergencyChange/Stimulus:ev_assign+' => '',
	'Class:EmergencyChange/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:EmergencyChange/Stimulus:ev_reopen+' => '',
	'Class:EmergencyChange/Stimulus:ev_plan' => 'Rencana',
	'Class:EmergencyChange/Stimulus:ev_plan+' => '',
	'Class:EmergencyChange/Stimulus:ev_approve' => 'Setujui',
	'Class:EmergencyChange/Stimulus:ev_approve+' => '',
	'Class:EmergencyChange/Stimulus:ev_replan' => 'Rencana Ulang',
	'Class:EmergencyChange/Stimulus:ev_replan+' => '',
	'Class:EmergencyChange/Stimulus:ev_notapprove' => 'Persetujuan Penolakan',
	'Class:EmergencyChange/Stimulus:ev_notapprove+' => '',
	'Class:EmergencyChange/Stimulus:ev_implement' => 'Implementasi',
	'Class:EmergencyChange/Stimulus:ev_implement+' => '',
	'Class:EmergencyChange/Stimulus:ev_monitor' => 'Monitor',
	'Class:EmergencyChange/Stimulus:ev_monitor+' => '',
	'Class:EmergencyChange/Stimulus:ev_finish' => 'Selesai',
	'Class:EmergencyChange/Stimulus:ev_finish+' => '',
));

//
// Class: Incident
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Incident' => 'Insiden',
	'Class:Incident+' => '',
	'Class:Incident/Attribute:status' => 'Status',
	'Class:Incident/Attribute:status+' => '',
	'Class:Incident/Attribute:status/Value:new' => 'Baru',
	'Class:Incident/Attribute:status/Value:new+' => '',
	'Class:Incident/Attribute:status/Value:escalated_tto' => 'TTO dieskalasi',
	'Class:Incident/Attribute:status/Value:escalated_tto+' => '',
	'Class:Incident/Attribute:status/Value:assigned' => 'Disematkan',
	'Class:Incident/Attribute:status/Value:assigned+' => '',
	'Class:Incident/Attribute:status/Value:escalated_ttr' => 'TTR disematkan',
	'Class:Incident/Attribute:status/Value:escalated_ttr+' => '',
	'Class:Incident/Attribute:status/Value:pending' => 'Ditunda',
	'Class:Incident/Attribute:status/Value:pending+' => '',
	'Class:Incident/Attribute:status/Value:resolved' => 'Diselesaikan',
	'Class:Incident/Attribute:status/Value:resolved+' => '',
	'Class:Incident/Attribute:status/Value:closed' => 'Ditutup',
	'Class:Incident/Attribute:status/Value:closed+' => '',
	'Class:Incident/Attribute:impact' => 'Dampak',
	'Class:Incident/Attribute:impact+' => '',
	'Class:Incident/Attribute:impact/Value:1' => 'Departemen',
	'Class:Incident/Attribute:impact/Value:1+' => '',
	'Class:Incident/Attribute:impact/Value:2' => 'Servis',
	'Class:Incident/Attribute:impact/Value:2+' => '',
	'Class:Incident/Attribute:impact/Value:3' => 'Personil',
	'Class:Incident/Attribute:impact/Value:3+' => '',
	'Class:Incident/Attribute:priority' => 'Prioritas',
	'Class:Incident/Attribute:priority+' => '',
	'Class:Incident/Attribute:priority/Value:1' => 'Kritis',
	'Class:Incident/Attribute:priority/Value:1+' => 'Kritis',
	'Class:Incident/Attribute:priority/Value:2' => 'tinggi',
	'Class:Incident/Attribute:priority/Value:2+' => 'tinggi',
	'Class:Incident/Attribute:priority/Value:3' => 'sedang',
	'Class:Incident/Attribute:priority/Value:3+' => 'sedang',
	'Class:Incident/Attribute:priority/Value:4' => 'rendah',
	'Class:Incident/Attribute:priority/Value:4+' => 'rendah',
	'Class:Incident/Attribute:urgency' => 'Mendesak',
	'Class:Incident/Attribute:urgency+' => '',
	'Class:Incident/Attribute:urgency/Value:1' => 'kritis',
	'Class:Incident/Attribute:urgency/Value:1+' => 'kritis',
	'Class:Incident/Attribute:urgency/Value:2' => 'tinggi',
	'Class:Incident/Attribute:urgency/Value:2+' => 'tinggi',
	'Class:Incident/Attribute:urgency/Value:3' => 'sedang',
	'Class:Incident/Attribute:urgency/Value:3+' => 'sedang',
	'Class:Incident/Attribute:urgency/Value:4' => 'rendah',
	'Class:Incident/Attribute:urgency/Value:4+' => 'rendah',
	'Class:Incident/Attribute:origin' => 'Origin/Asal',
	'Class:Incident/Attribute:origin+' => '',
	'Class:Incident/Attribute:origin/Value:mail' => 'mail',
	'Class:Incident/Attribute:origin/Value:mail+' => 'mail',
	'Class:Incident/Attribute:origin/Value:monitoring' => 'monitoring',
	'Class:Incident/Attribute:origin/Value:monitoring+' => 'monitoring',
	'Class:Incident/Attribute:origin/Value:phone' => 'telepon',
	'Class:Incident/Attribute:origin/Value:phone+' => 'telepon',
	'Class:Incident/Attribute:origin/Value:portal' => 'portal',
	'Class:Incident/Attribute:origin/Value:portal+' => 'portal',
	'Class:Incident/Attribute:service_id' => 'Servis',
	'Class:Incident/Attribute:service_id+' => '',
	'Class:Incident/Attribute:service_name' => 'Nama Servis',
	'Class:Incident/Attribute:service_name+' => '',
	'Class:Incident/Attribute:servicesubcategory_id' => 'Sub kategori servis',
	'Class:Incident/Attribute:servicesubcategory_id+' => '',
	'Class:Incident/Attribute:servicesubcategory_name' => 'Nama Sub kategori servis',
	'Class:Incident/Attribute:servicesubcategory_name+' => '',
	'Class:Incident/Attribute:escalation_flag' => 'Tandai Penting',
	'Class:Incident/Attribute:escalation_flag+' => '',
	'Class:Incident/Attribute:escalation_flag/Value:no' => 'tidak',
	'Class:Incident/Attribute:escalation_flag/Value:no+' => 'Tidak',
	'Class:Incident/Attribute:escalation_flag/Value:yes' => 'Ya',
	'Class:Incident/Attribute:escalation_flag/Value:yes+' => 'Ya',
	'Class:Incident/Attribute:escalation_reason' => 'Alasan penting',
	'Class:Incident/Attribute:escalation_reason+' => '',
	'Class:Incident/Attribute:assignment_date' => 'Tanggal Penugasan',
	'Class:Incident/Attribute:assignment_date+' => '',
	'Class:Incident/Attribute:resolution_date' => 'Tanggal Penyelesaian',
	'Class:Incident/Attribute:resolution_date+' => '',
	'Class:Incident/Attribute:last_pending_date' => 'Tanggal terakhir penundaan',
	'Class:Incident/Attribute:last_pending_date+' => '',
	'Class:Incident/Attribute:cumulatedpending' => 'Penundaan diakumulasi',
	'Class:Incident/Attribute:cumulatedpending+' => '',
	'Class:Incident/Attribute:tto' => 'tto',
	'Class:Incident/Attribute:tto+' => '',
	'Class:Incident/Attribute:ttr' => 'ttr',
	'Class:Incident/Attribute:ttr+' => '',
	'Class:Incident/Attribute:tto_escalation_deadline' => 'Tenggat TTO',
	'Class:Incident/Attribute:tto_escalation_deadline+' => '',
	'Class:Incident/Attribute:sla_tto_passed' => 'SLA tto terlewati',
	'Class:Incident/Attribute:sla_tto_passed+' => '',
	'Class:Incident/Attribute:sla_tto_over' => 'SLA tto dilampaui',
	'Class:Incident/Attribute:sla_tto_over+' => '',
	'Class:Incident/Attribute:ttr_escalation_deadline' => 'Tenggat TTR',
	'Class:Incident/Attribute:ttr_escalation_deadline+' => '',
	'Class:Incident/Attribute:sla_ttr_passed' => 'SLA ttr terlewati',
	'Class:Incident/Attribute:sla_ttr_passed+' => '',
	'Class:Incident/Attribute:sla_ttr_over' => 'SLA ttr dilampaui',
	'Class:Incident/Attribute:sla_ttr_over+' => '',
	'Class:Incident/Attribute:time_spent' => 'Penundaan penyelesaian',
	'Class:Incident/Attribute:time_spent+' => '',
	'Class:Incident/Attribute:resolution_code' => 'Kode Penyelesaian',
	'Class:Incident/Attribute:resolution_code+' => '',
	'Class:Incident/Attribute:resolution_code/Value:assistance' => 'bantuan',
	'Class:Incident/Attribute:resolution_code/Value:assistance+' => 'bantuan',
	'Class:Incident/Attribute:resolution_code/Value:bug fixed' => 'bug fixed',
	'Class:Incident/Attribute:resolution_code/Value:bug fixed+' => 'bug fixed',
	'Class:Incident/Attribute:resolution_code/Value:hardware repair' => 'perbaikan hardware',
	'Class:Incident/Attribute:resolution_code/Value:hardware repair+' => 'perbaikan hardware',
	'Class:Incident/Attribute:resolution_code/Value:other' => 'lainnya',
	'Class:Incident/Attribute:resolution_code/Value:other+' => 'lainnya',
	'Class:Incident/Attribute:resolution_code/Value:software patch' => 'software patch',
	'Class:Incident/Attribute:resolution_code/Value:software patch+' => 'software patch',
	'Class:Incident/Attribute:resolution_code/Value:system update' => 'perbaharuan/update system ',
	'Class:Incident/Attribute:resolution_code/Value:system update+' => 'perbaharuan/update update',
	'Class:Incident/Attribute:resolution_code/Value:training' => 'training',
	'Class:Incident/Attribute:resolution_code/Value:training+' => 'training',
	'Class:Incident/Attribute:solution' => 'Solusi',
	'Class:Incident/Attribute:solution+' => '',
	'Class:Incident/Attribute:pending_reason' => 'Alasan Penundaan',
	'Class:Incident/Attribute:pending_reason+' => '',
	'Class:Incident/Attribute:parent_incident_id' => 'Induk Insiden',
	'Class:Incident/Attribute:parent_incident_id+' => '',
	'Class:Incident/Attribute:parent_incident_ref' => 'Ref Induks Insiden',
	'Class:Incident/Attribute:parent_incident_ref+' => '',
	'Class:Incident/Attribute:parent_problem_id' => 'Id induk Problem',
	'Class:Incident/Attribute:parent_problem_id+' => '',
	'Class:Incident/Attribute:parent_problem_ref' => 'Ref',
	'Class:Incident/Attribute:parent_problem_ref+' => '',
	'Class:Incident/Attribute:parent_change_id' => 'Induk Perubahan',
	'Class:Incident/Attribute:parent_change_id+' => '',
	'Class:Incident/Attribute:parent_change_ref' => 'Ref Induk Perubahan',
	'Class:Incident/Attribute:parent_change_ref+' => '',
	'Class:Incident/Attribute:related_request_list' => 'Daftar permintaan terkait',
	'Class:Incident/Attribute:related_request_list+' => '',
	'Class:Incident/Attribute:child_incidents_list' => 'Insiden turunan',
	'Class:Incident/Attribute:child_incidents_list+' => 'Semua insiden turunan yang terkait dengan insiden ini ',
	'Class:Incident/Attribute:public_log' => 'Log Publik',
	'Class:Incident/Attribute:public_log+' => '',
	'Class:Incident/Attribute:user_satisfaction' => 'Kepusaan Pengguna',
	'Class:Incident/Attribute:user_satisfaction+' => '',
	'Class:Incident/Attribute:user_satisfaction/Value:1' => 'Sangat Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:1+' => 'Sangat Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:2' => 'Cukup Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:2+' => 'Cukup Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:3' => 'Kurang Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:3+' => 'Kurang Memuaskan',
	'Class:Incident/Attribute:user_satisfaction/Value:4' => 'Sangat mengecewakan',
	'Class:Incident/Attribute:user_satisfaction/Value:4+' => 'Sangat mengecewakan',
	'Class:Incident/Attribute:user_comment' => 'Komentar Pengguna',
	'Class:Incident/Attribute:user_comment+' => '',
	'Class:Incident/Attribute:parent_incident_id_friendlyname' => 'parent_incident_id_friendlyname',
	'Class:Incident/Attribute:parent_incident_id_friendlyname+' => '',
	'Class:Incident/Stimulus:ev_assign' => 'Sematkan',
	'Class:Incident/Stimulus:ev_assign+' => '',
	'Class:Incident/Stimulus:ev_reassign' => 'Sematkan Ulang',
	'Class:Incident/Stimulus:ev_reassign+' => '',
	'Class:Incident/Stimulus:ev_pending' => 'Tunda',
	'Class:Incident/Stimulus:ev_pending+' => '',
	'Class:Incident/Stimulus:ev_timeout' => 'Timeout',
	'Class:Incident/Stimulus:ev_timeout+' => '',
	'Class:Incident/Stimulus:ev_autoresolve' => 'Otomatis Selesai',
	'Class:Incident/Stimulus:ev_autoresolve+' => '',
	'Class:Incident/Stimulus:ev_autoclose' => 'Otomatis ditutup',
	'Class:Incident/Stimulus:ev_autoclose+' => '',
	'Class:Incident/Stimulus:ev_resolve' => 'Tandai telah selesai',
	'Class:Incident/Stimulus:ev_resolve+' => '',
	'Class:Incident/Stimulus:ev_close' => 'Tutup permintaan ini',
	'Class:Incident/Stimulus:ev_close+' => '',
	'Class:Incident/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:Incident/Stimulus:ev_reopen+' => '',
));

//
// Class: KnownError
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:KnownError' => 'Known Error',
	'Class:KnownError+' => 'Dokumentasi Error dari isu yang sudah diketahui',
	'Class:KnownError/Attribute:name' => 'Nama',
	'Class:KnownError/Attribute:name+' => '',
	'Class:KnownError/Attribute:org_id' => 'Pelanggan',
	'Class:KnownError/Attribute:org_id+' => '',
	'Class:KnownError/Attribute:cust_name' => 'Nama Pelanggan',
	'Class:KnownError/Attribute:cust_name+' => '',
	'Class:KnownError/Attribute:problem_id' => 'Problem Terkait',
	'Class:KnownError/Attribute:problem_id+' => '',
	'Class:KnownError/Attribute:problem_ref' => 'Ref Problem Terkait',
	'Class:KnownError/Attribute:problem_ref+' => '',
	'Class:KnownError/Attribute:symptom' => 'Gejala',
	'Class:KnownError/Attribute:symptom+' => '',
	'Class:KnownError/Attribute:root_cause' => 'Akar Masalah',
	'Class:KnownError/Attribute:root_cause+' => '',
	'Class:KnownError/Attribute:workaround' => 'Work around',
	'Class:KnownError/Attribute:workaround+' => '',
	'Class:KnownError/Attribute:solution' => 'Solusi',
	'Class:KnownError/Attribute:solution+' => '',
	'Class:KnownError/Attribute:error_code' => 'Kode Error',
	'Class:KnownError/Attribute:error_code+' => '',
	'Class:KnownError/Attribute:domain' => 'Domain',
	'Class:KnownError/Attribute:domain+' => '',
	'Class:KnownError/Attribute:domain/Value:Application' => 'Aplikasi',
	'Class:KnownError/Attribute:domain/Value:Application+' => 'Aplikasi',
	'Class:KnownError/Attribute:domain/Value:Desktop' => 'Desktop',
	'Class:KnownError/Attribute:domain/Value:Desktop+' => 'Desktop',
	'Class:KnownError/Attribute:domain/Value:Network' => 'Jaringan',
	'Class:KnownError/Attribute:domain/Value:Network+' => 'Jaringan',
	'Class:KnownError/Attribute:domain/Value:Server' => 'Server',
	'Class:KnownError/Attribute:domain/Value:Server+' => 'Server',
	'Class:KnownError/Attribute:vendor' => 'Vendor',
	'Class:KnownError/Attribute:vendor+' => '',
	'Class:KnownError/Attribute:model' => 'Model',
	'Class:KnownError/Attribute:model+' => '',
	'Class:KnownError/Attribute:version' => 'Versi',
	'Class:KnownError/Attribute:version+' => '',
	'Class:KnownError/Attribute:ci_list' => 'CIs',
	'Class:KnownError/Attribute:ci_list+' => 'Semua item konfigurasi yang berelasi dengan known error ini',
	'Class:KnownError/Attribute:document_list' => 'Dokumen',
	'Class:KnownError/Attribute:document_list+' => 'Semua Dokumen yang terkait dengan known error ini',
));

//
// Class: lnkErrorToFunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkErrorToFunctionalCI' => 'Kaitan Error --> CI Fungsional',
	'Class:lnkErrorToFunctionalCI+' => 'Infrastruktur terkait dengan known error',
	'Class:lnkErrorToFunctionalCI/Attribute:functionalci_id' => 'CI',
	'Class:lnkErrorToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkErrorToFunctionalCI/Attribute:functionalci_name' => 'Nama CI',
	'Class:lnkErrorToFunctionalCI/Attribute:functionalci_name+' => '',
	'Class:lnkErrorToFunctionalCI/Attribute:error_id' => 'Error',
	'Class:lnkErrorToFunctionalCI/Attribute:error_id+' => '',
	'Class:lnkErrorToFunctionalCI/Attribute:error_name' => 'Nama Error',
	'Class:lnkErrorToFunctionalCI/Attribute:error_name+' => '',
	'Class:lnkErrorToFunctionalCI/Attribute:reason' => 'Alasan',
	'Class:lnkErrorToFunctionalCI/Attribute:reason+' => '',
));

//
// Class: lnkDocumentToError
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToError' => 'Kaitan Dokumen --> Error',
	'Class:lnkDocumentToError+' => 'Kaitan antara dokumen dengan  known error',
	'Class:lnkDocumentToError/Attribute:document_id' => 'Dokument',
	'Class:lnkDocumentToError/Attribute:document_id+' => '',
	'Class:lnkDocumentToError/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToError/Attribute:document_name+' => '',
	'Class:lnkDocumentToError/Attribute:error_id' => 'Error',
	'Class:lnkDocumentToError/Attribute:error_id+' => '',
	'Class:lnkDocumentToError/Attribute:error_name' => 'Nama Error',
	'Class:lnkDocumentToError/Attribute:error_name+' => '',
	'Class:lnkDocumentToError/Attribute:link_type' => 'link_type',
	'Class:lnkDocumentToError/Attribute:link_type+' => '',
));

//
// Class: FAQ
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:FAQ' => 'FAQ',
	'Class:FAQ+' => 'Frequently asked questions',
	'Class:FAQ/Attribute:title' => 'Judul',
	'Class:FAQ/Attribute:title+' => '',
	'Class:FAQ/Attribute:summary' => 'Ringkasan',
	'Class:FAQ/Attribute:summary+' => '',
	'Class:FAQ/Attribute:description' => 'Deskripsi',
	'Class:FAQ/Attribute:description+' => '',
	'Class:FAQ/Attribute:category_id' => 'Kategori',
	'Class:FAQ/Attribute:category_id+' => '',
	'Class:FAQ/Attribute:category_name' => 'Nama Kategori',
	'Class:FAQ/Attribute:category_name+' => '',
	'Class:FAQ/Attribute:error_code' => 'Kode Error',
	'Class:FAQ/Attribute:error_code+' => '',
	'Class:FAQ/Attribute:key_words' => 'Kata Kunci',
	'Class:FAQ/Attribute:key_words+' => '',
));

//
// Class: FAQCategory
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:FAQCategory' => 'Kategori FAQ ',
	'Class:FAQCategory+' => 'Kategori untuk FAQ',
	'Class:FAQCategory/Attribute:name' => 'Nama',
	'Class:FAQCategory/Attribute:name+' => '',
	'Class:FAQCategory/Attribute:faq_list' => 'FAQs',
	'Class:FAQCategory/Attribute:faq_list+' => 'Semua FAQ yang terkait dengan kategori ini',
));

//
// Class: Problem
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Problem' => 'Problem',
	'Class:Problem+' => '',
	'Class:Problem/Attribute:status' => 'Status',
	'Class:Problem/Attribute:status+' => '',
	'Class:Problem/Attribute:status/Value:new' => 'Baru',
	'Class:Problem/Attribute:status/Value:new+' => '',
	'Class:Problem/Attribute:status/Value:assigned' => 'Disematkan',
	'Class:Problem/Attribute:status/Value:assigned+' => '',
	'Class:Problem/Attribute:status/Value:resolved' => 'Diselesaikan',
	'Class:Problem/Attribute:status/Value:resolved+' => '',
	'Class:Problem/Attribute:status/Value:closed' => 'Ditutup',
	'Class:Problem/Attribute:status/Value:closed+' => '',
	'Class:Problem/Attribute:service_id' => 'Servis',
	'Class:Problem/Attribute:service_id+' => '',
	'Class:Problem/Attribute:service_name' => 'Nama Servis',
	'Class:Problem/Attribute:service_name+' => '',
	'Class:Problem/Attribute:servicesubcategory_id' => 'Sub Kategori Servis',
	'Class:Problem/Attribute:servicesubcategory_id+' => '',
	'Class:Problem/Attribute:servicesubcategory_name' => 'Sub Kategori Servis',
	'Class:Problem/Attribute:servicesubcategory_name+' => '',
	'Class:Problem/Attribute:product' => 'Produk',
	'Class:Problem/Attribute:product+' => '',
	'Class:Problem/Attribute:impact' => 'Dampak',
	'Class:Problem/Attribute:impact+' => '',
	'Class:Problem/Attribute:impact/Value:1' => 'Departemen',
	'Class:Problem/Attribute:impact/Value:1+' => '',
	'Class:Problem/Attribute:impact/Value:2' => 'Servis',
	'Class:Problem/Attribute:impact/Value:2+' => '',
	'Class:Problem/Attribute:impact/Value:3' => 'Personil',
	'Class:Problem/Attribute:impact/Value:3+' => '',
	'Class:Problem/Attribute:urgency' => 'Urgensi',
	'Class:Problem/Attribute:urgency+' => '',
	'Class:Problem/Attribute:urgency/Value:1' => 'Kritis',
	'Class:Problem/Attribute:urgency/Value:1+' => 'Kritis',
	'Class:Problem/Attribute:urgency/Value:2' => 'tinggi',
	'Class:Problem/Attribute:urgency/Value:2+' => 'tinggi',
	'Class:Problem/Attribute:urgency/Value:3' => 'sedang',
	'Class:Problem/Attribute:urgency/Value:3+' => 'sedang',
	'Class:Problem/Attribute:urgency/Value:4' => 'rendah',
	'Class:Problem/Attribute:urgency/Value:4+' => 'rendah',
	'Class:Problem/Attribute:priority' => 'Prioritas',
	'Class:Problem/Attribute:priority+' => '',
	'Class:Problem/Attribute:priority/Value:1' => 'Kritis',
	'Class:Problem/Attribute:priority/Value:1+' => 'Kritis',
	'Class:Problem/Attribute:priority/Value:2' => 'Tinggi',
	'Class:Problem/Attribute:priority/Value:2+' => 'Tinggi',
	'Class:Problem/Attribute:priority/Value:3' => 'Sedang',
	'Class:Problem/Attribute:priority/Value:3+' => 'Sedang',
	'Class:Problem/Attribute:priority/Value:4' => 'Rendah',
	'Class:Problem/Attribute:priority/Value:4+' => 'Rendah',
	'Class:Problem/Attribute:related_change_id' => 'Perubahan Terkait',
	'Class:Problem/Attribute:related_change_id+' => '',
	'Class:Problem/Attribute:related_change_ref' => 'Ref Perubahan Terkait',
	'Class:Problem/Attribute:related_change_ref+' => '',
	'Class:Problem/Attribute:assignment_date' => 'Ref Penugasan',
	'Class:Problem/Attribute:assignment_date+' => '',
	'Class:Problem/Attribute:resolution_date' => 'Tanggal Resolusi',
	'Class:Problem/Attribute:resolution_date+' => '',
	'Class:Problem/Attribute:knownerrors_list' => 'Known Errors',
	'Class:Problem/Attribute:knownerrors_list+' => 'Semua known errors yang terkait dengan Problem ini',
	'Class:Problem/Attribute:related_request_list' => 'Permintaan Terkait',
	'Class:Problem/Attribute:related_request_list+' => 'Semua permintaan yang terkait dengan problem ini',
	'Class:Problem/Stimulus:ev_assign' => 'Sematkan',
	'Class:Problem/Stimulus:ev_assign+' => '',
	'Class:Problem/Stimulus:ev_reassign' => 'Sematkan Ulang',
	'Class:Problem/Stimulus:ev_reassign+' => '',
	'Class:Problem/Stimulus:ev_resolve' => 'Selesai',
	'Class:Problem/Stimulus:ev_resolve+' => '',
	'Class:Problem/Stimulus:ev_close' => 'Tutup',
	'Class:Problem/Stimulus:ev_close+' => '',
));

//
// Class: UserRequest
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:UserRequest' => 'Permintaan Pengguna',
	'Class:UserRequest+' => '',
	'Class:UserRequest/Attribute:status' => 'Status',
	'Class:UserRequest/Attribute:status+' => '',
	'Class:UserRequest/Attribute:status/Value:new' => 'Baru',
	'Class:UserRequest/Attribute:status/Value:new+' => '',
	'Class:UserRequest/Attribute:status/Value:escalated_tto' => 'TTO di-eskalasi',
	'Class:UserRequest/Attribute:status/Value:escalated_tto+' => '',
	'Class:UserRequest/Attribute:status/Value:assigned' => 'Disematkan',
	'Class:UserRequest/Attribute:status/Value:assigned+' => '',
	'Class:UserRequest/Attribute:status/Value:escalated_ttr' => 'TTR di-eskalasi',
	'Class:UserRequest/Attribute:status/Value:escalated_ttr+' => '',
	'Class:UserRequest/Attribute:status/Value:waiting_for_approval' => 'Menunggu persetujuan',
	'Class:UserRequest/Attribute:status/Value:waiting_for_approval+' => '',
	'Class:UserRequest/Attribute:status/Value:approved' => 'Disetujui',
	'Class:UserRequest/Attribute:status/Value:approved+' => '',
	'Class:UserRequest/Attribute:status/Value:rejected' => 'Ditolak',
	'Class:UserRequest/Attribute:status/Value:rejected+' => '',
	'Class:UserRequest/Attribute:status/Value:pending' => 'Ditunda',
	'Class:UserRequest/Attribute:status/Value:pending+' => '',
	'Class:UserRequest/Attribute:status/Value:resolved' => 'Selesai',
	'Class:UserRequest/Attribute:status/Value:resolved+' => '',
	'Class:UserRequest/Attribute:status/Value:closed' => 'Ditutup',
	'Class:UserRequest/Attribute:status/Value:closed+' => '',
	'Class:UserRequest/Attribute:request_type' => 'Tipe Permintaan',
	'Class:UserRequest/Attribute:request_type+' => '',
	'Class:UserRequest/Attribute:request_type/Value:service_request' => 'Permintaan Servis',
	'Class:UserRequest/Attribute:request_type/Value:service_request+' => 'Permintaan Servis',
	'Class:UserRequest/Attribute:impact' => 'Impact',
	'Class:UserRequest/Attribute:impact+' => '',
	'Class:UserRequest/Attribute:impact/Value:1' => 'Departemen',
	'Class:UserRequest/Attribute:impact/Value:1+' => '',
	'Class:UserRequest/Attribute:impact/Value:2' => 'Servis',
	'Class:UserRequest/Attribute:impact/Value:2+' => '',
	'Class:UserRequest/Attribute:impact/Value:3' => 'Personil',
	'Class:UserRequest/Attribute:impact/Value:3+' => '',
	'Class:UserRequest/Attribute:priority' => 'Prioritas',
	'Class:UserRequest/Attribute:priority+' => '',
	'Class:UserRequest/Attribute:priority/Value:1' => 'Kritis',
	'Class:UserRequest/Attribute:priority/Value:1+' => 'Kritis',
	'Class:UserRequest/Attribute:priority/Value:2' => 'tinggi',
	'Class:UserRequest/Attribute:priority/Value:2+' => 'tinggi',
	'Class:UserRequest/Attribute:priority/Value:3' => 'sedang',
	'Class:UserRequest/Attribute:priority/Value:3+' => 'sedang',
	'Class:UserRequest/Attribute:priority/Value:4' => 'rendah',
	'Class:UserRequest/Attribute:priority/Value:4+' => 'rendah',
	'Class:UserRequest/Attribute:urgency' => 'Urgensi',
	'Class:UserRequest/Attribute:urgency+' => '',
	'Class:UserRequest/Attribute:urgency/Value:1' => 'kritis',
	'Class:UserRequest/Attribute:urgency/Value:1+' => 'kritis',
	'Class:UserRequest/Attribute:urgency/Value:2' => 'tinggi',
	'Class:UserRequest/Attribute:urgency/Value:2+' => 'tinggi',
	'Class:UserRequest/Attribute:urgency/Value:3' => 'sedang',
	'Class:UserRequest/Attribute:urgency/Value:3+' => 'sedang',
	'Class:UserRequest/Attribute:urgency/Value:4' => 'rendah',
	'Class:UserRequest/Attribute:urgency/Value:4+' => 'rendah',
	'Class:UserRequest/Attribute:origin' => 'Origin/Sember',
	'Class:UserRequest/Attribute:origin+' => '',
	'Class:UserRequest/Attribute:origin/Value:mail' => 'mail',
	'Class:UserRequest/Attribute:origin/Value:mail+' => 'mail',
	'Class:UserRequest/Attribute:origin/Value:phone' => 'telepon',
	'Class:UserRequest/Attribute:origin/Value:phone+' => 'telepon',
	'Class:UserRequest/Attribute:origin/Value:portal' => 'portal',
	'Class:UserRequest/Attribute:origin/Value:portal+' => 'portal',
	'Class:UserRequest/Attribute:approver_id' => 'Yang Mengetujui',
	'Class:UserRequest/Attribute:approver_id+' => '',
	'Class:UserRequest/Attribute:approver_email' => 'Email Yang Menyetujui',
	'Class:UserRequest/Attribute:approver_email+' => '',
	'Class:UserRequest/Attribute:service_id' => 'Servis',
	'Class:UserRequest/Attribute:service_id+' => '',
	'Class:UserRequest/Attribute:service_name' => 'Nama Servis',
	'Class:UserRequest/Attribute:service_name+' => '',
	'Class:UserRequest/Attribute:servicesubcategory_id' => 'Sub Kategori Servis',
	'Class:UserRequest/Attribute:servicesubcategory_id+' => '',
	'Class:UserRequest/Attribute:servicesubcategory_name' => 'Nama Sub Kategori',
	'Class:UserRequest/Attribute:servicesubcategory_name+' => '',
	'Class:UserRequest/Attribute:escalation_flag' => 'Tandai Penting',
	'Class:UserRequest/Attribute:escalation_flag+' => '',
	'Class:UserRequest/Attribute:escalation_flag/Value:no' => 'tidak',
	'Class:UserRequest/Attribute:escalation_flag/Value:no+' => 'tidak',
	'Class:UserRequest/Attribute:escalation_flag/Value:yes' => 'Ya',
	'Class:UserRequest/Attribute:escalation_flag/Value:yes+' => 'Ya',
	'Class:UserRequest/Attribute:escalation_reason' => 'Alasan Penting',
	'Class:UserRequest/Attribute:escalation_reason+' => '',
	'Class:UserRequest/Attribute:assignment_date' => 'Tanggal Penugasan',
	'Class:UserRequest/Attribute:assignment_date+' => '',
	'Class:UserRequest/Attribute:resolution_date' => 'Tanggal Penyelesaian',
	'Class:UserRequest/Attribute:resolution_date+' => '',
	'Class:UserRequest/Attribute:last_pending_date' => 'Tanggal terakhir pernundaan',
	'Class:UserRequest/Attribute:last_pending_date+' => '',
	'Class:UserRequest/Attribute:cumulatedpending' => 'Akumulasi Penundaan',
	'Class:UserRequest/Attribute:cumulatedpending+' => '',
	'Class:UserRequest/Attribute:tto' => 'TTO',
	'Class:UserRequest/Attribute:tto+' => '',
	'Class:UserRequest/Attribute:ttr' => 'TTR',
	'Class:UserRequest/Attribute:ttr+' => '',
	'Class:UserRequest/Attribute:tto_escalation_deadline' => 'Tenggat TTO',
	'Class:UserRequest/Attribute:tto_escalation_deadline+' => '',
	'Class:UserRequest/Attribute:sla_tto_passed' => 'SLA tto dilampaui',
	'Class:UserRequest/Attribute:sla_tto_passed+' => '',
	'Class:UserRequest/Attribute:sla_tto_over' => 'SLA tto lewat',
	'Class:UserRequest/Attribute:sla_tto_over+' => '',
	'Class:UserRequest/Attribute:ttr_escalation_deadline' => 'Tenggat TTR',
	'Class:UserRequest/Attribute:ttr_escalation_deadline+' => '',
	'Class:UserRequest/Attribute:sla_ttr_passed' => 'SLA ttr dilampaui',
	'Class:UserRequest/Attribute:sla_ttr_passed+' => '',
	'Class:UserRequest/Attribute:sla_ttr_over' => 'SLA ttr lewati',
	'Class:UserRequest/Attribute:sla_ttr_over+' => '',
	'Class:UserRequest/Attribute:time_spent' => 'Penundaan Resolusi',
	'Class:UserRequest/Attribute:time_spent+' => '',
	'Class:UserRequest/Attribute:resolution_code' => 'Kode Resolusi',
	'Class:UserRequest/Attribute:resolution_code+' => '',
	'Class:UserRequest/Attribute:resolution_code/Value:assistance' => 'bantuan',
	'Class:UserRequest/Attribute:resolution_code/Value:assistance+' => 'bantuan',
	'Class:UserRequest/Attribute:resolution_code/Value:bug fixed' => 'bug fixed',
	'Class:UserRequest/Attribute:resolution_code/Value:bug fixed+' => 'bug fixed',
	'Class:UserRequest/Attribute:resolution_code/Value:hardware repair' => 'perbaikan hardware',
	'Class:UserRequest/Attribute:resolution_code/Value:hardware repair+' => 'perbaikan hardware',
	'Class:UserRequest/Attribute:resolution_code/Value:other' => 'lainnya',
	'Class:UserRequest/Attribute:resolution_code/Value:other+' => 'lainnya',
	'Class:UserRequest/Attribute:resolution_code/Value:software patch' => 'software patch',
	'Class:UserRequest/Attribute:resolution_code/Value:software patch+' => 'software patch',
	'Class:UserRequest/Attribute:resolution_code/Value:system update' => 'perbaharuan system',
	'Class:UserRequest/Attribute:resolution_code/Value:system update+' => 'perbaharuan  update',
	'Class:UserRequest/Attribute:resolution_code/Value:training' => 'training',
	'Class:UserRequest/Attribute:resolution_code/Value:training+' => 'training',
	'Class:UserRequest/Attribute:solution' => 'Solusi',
	'Class:UserRequest/Attribute:solution+' => '',
	'Class:UserRequest/Attribute:pending_reason' => 'Aasan Penundaan',
	'Class:UserRequest/Attribute:pending_reason+' => '',
	'Class:UserRequest/Attribute:parent_request_id' => 'Induk Permintaan',
	'Class:UserRequest/Attribute:parent_request_id+' => '',
	'Class:UserRequest/Attribute:parent_request_ref' => 'Ref Permintaan',
	'Class:UserRequest/Attribute:parent_request_ref+' => '',
	'Class:UserRequest/Attribute:parent_incident_id' => 'Induk Insiden',
	'Class:UserRequest/Attribute:parent_incident_id+' => '',
	'Class:UserRequest/Attribute:parent_incident_ref' => 'Ref',
	'Class:UserRequest/Attribute:parent_incident_ref+' => '',
	'Class:UserRequest/Attribute:parent_problem_id' => 'Induk Problem',
	'Class:UserRequest/Attribute:parent_problem_id+' => '',
	'Class:UserRequest/Attribute:parent_problem_ref' => 'Ref problem',
	'Class:UserRequest/Attribute:parent_problem_ref+' => '',
	'Class:UserRequest/Attribute:parent_change_id' => 'Induk Perubahan',
	'Class:UserRequest/Attribute:parent_change_id+' => '',
	'Class:UserRequest/Attribute:parent_change_ref' => 'Ref Perubahan',
	'Class:UserRequest/Attribute:parent_change_ref+' => '',
	'Class:UserRequest/Attribute:related_request_list' => 'Permintaan turunan',
	'Class:UserRequest/Attribute:related_request_list+' => 'Semua permintaan terkait dengan permintaan induk ini',
	'Class:UserRequest/Attribute:public_log' => 'Log Publik',
	'Class:UserRequest/Attribute:public_log+' => '',
	'Class:UserRequest/Attribute:user_satisfaction' => 'Kepuasan pengguna',
	'Class:UserRequest/Attribute:user_satisfaction+' => '',
	'Class:UserRequest/Attribute:user_satisfaction/Value:1' => 'Sangat Memuaskan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:1+' => 'Sangat Memuaskan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:2' => 'Cukup memuaskan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:2+' => 'Cukup memuaskan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:3' => 'Agak mengecewakan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:3+' => 'Agak mengecewakan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:4' => 'Sangat Mengecewakan',
	'Class:UserRequest/Attribute:user_satisfaction/Value:4+' => 'Sangat Mengecewakan',
	'Class:UserRequest/Attribute:user_comment' => 'Komentar Pengguna',
	'Class:UserRequest/Attribute:user_comment+' => '',
	'Class:UserRequest/Attribute:parent_request_id_friendlyname' => 'parent_request_id_friendlyname',
	'Class:UserRequest/Attribute:parent_request_id_friendlyname+' => '',
	'Class:UserRequest/Stimulus:ev_assign' => 'Sematkan',
	'Class:UserRequest/Stimulus:ev_assign+' => '',
	'Class:UserRequest/Stimulus:ev_reassign' => 'Sematkan ulang',
	'Class:UserRequest/Stimulus:ev_reassign+' => '',
	'Class:UserRequest/Stimulus:ev_approve' => 'Persetujuan',
	'Class:UserRequest/Stimulus:ev_approve+' => '',
	'Class:UserRequest/Stimulus:ev_reject' => 'Tolak',
	'Class:UserRequest/Stimulus:ev_reject+' => '',
	'Class:UserRequest/Stimulus:ev_pending' => 'Penundaan',
	'Class:UserRequest/Stimulus:ev_pending+' => '',
	'Class:UserRequest/Stimulus:ev_timeout' => 'Timeout',
	'Class:UserRequest/Stimulus:ev_timeout+' => '',
	'Class:UserRequest/Stimulus:ev_autoresolve' => 'Penyelesaian otomatis',
	'Class:UserRequest/Stimulus:ev_autoresolve+' => '',
	'Class:UserRequest/Stimulus:ev_autoclose' => 'Penutupan Otomatis',
	'Class:UserRequest/Stimulus:ev_autoclose+' => '',
	'Class:UserRequest/Stimulus:ev_resolve' => 'Tandai telah diselesaikan',
	'Class:UserRequest/Stimulus:ev_resolve+' => '',
	'Class:UserRequest/Stimulus:ev_close' => 'Tutup Permintaan ini',
	'Class:UserRequest/Stimulus:ev_close+' => '',
	'Class:UserRequest/Stimulus:ev_reopen' => 'Buka Ulang',
	'Class:UserRequest/Stimulus:ev_reopen+' => '',
	'Class:UserRequest/Stimulus:ev_wait_for_approval' => 'Menunggu Persetujuan',
	'Class:UserRequest/Stimulus:ev_wait_for_approval+' => '',
));

//
// Class: ContractType
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ContractType' => 'Tipe Pengguna',
	'Class:ContractType+' => '',
));

//
// Class: Contract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Contract' => 'Kontrak',
	'Class:Contract+' => '',
	'Class:Contract/Attribute:name' => 'Nama',
	'Class:Contract/Attribute:name+' => '',
	'Class:Contract/Attribute:org_id' => 'Organisasi',
	'Class:Contract/Attribute:org_id+' => '',
	'Class:Contract/Attribute:organization_name' => 'Nama Organisasi',
	'Class:Contract/Attribute:organization_name+' => 'Nama Umum',
	'Class:Contract/Attribute:contacts_list' => 'Kontak',
	'Class:Contract/Attribute:contacts_list+' => 'Semua kontak untuk kontrak pelanggan ini',
	'Class:Contract/Attribute:documents_list' => 'Dokumen',
	'Class:Contract/Attribute:documents_list+' => 'Semua dokumen untuk kontrak pelanggan ini',
	'Class:Contract/Attribute:description' => 'Deskripsi',
	'Class:Contract/Attribute:description+' => '',
	'Class:Contract/Attribute:start_date' => 'Tanggal Mulai',
	'Class:Contract/Attribute:start_date+' => '',
	'Class:Contract/Attribute:end_date' => 'Tanggal Akhir',
	'Class:Contract/Attribute:end_date+' => '',
	'Class:Contract/Attribute:cost' => 'Biaya',
	'Class:Contract/Attribute:cost+' => '',
	'Class:Contract/Attribute:cost_currency' => 'Mata Uang',
	'Class:Contract/Attribute:cost_currency+' => '',
	'Class:Contract/Attribute:cost_currency/Value:dollars' => 'Dolar',
	'Class:Contract/Attribute:cost_currency/Value:dollars+' => '',
	'Class:Contract/Attribute:cost_currency/Value:euros' => 'Euro',
	'Class:Contract/Attribute:cost_currency/Value:euros+' => '',
	'Class:Contract/Attribute:contracttype_id' => 'Tipe Kontrak',
	'Class:Contract/Attribute:contracttype_id+' => '',
	'Class:Contract/Attribute:contracttype_name' => 'Nama Tipe Kontrak',
	'Class:Contract/Attribute:contracttype_name+' => '',
	'Class:Contract/Attribute:billing_frequency' => 'Frekuensi Penagihan',
	'Class:Contract/Attribute:billing_frequency+' => '',
	'Class:Contract/Attribute:cost_unit' => 'Unit Biaya',
	'Class:Contract/Attribute:cost_unit+' => '',
	'Class:Contract/Attribute:provider_id' => 'Provider',
	'Class:Contract/Attribute:provider_id+' => '',
	'Class:Contract/Attribute:provider_name' => 'Nama Provider',
	'Class:Contract/Attribute:provider_name+' => '',
	'Class:Contract/Attribute:status' => 'Status',
	'Class:Contract/Attribute:status+' => '',
	'Class:Contract/Attribute:status/Value:implementation' => 'implementasi',
	'Class:Contract/Attribute:status/Value:implementation+' => 'implementasi',
	'Class:Contract/Attribute:status/Value:obsolete' => 'usang',
	'Class:Contract/Attribute:status/Value:obsolete+' => 'usang',
	'Class:Contract/Attribute:status/Value:production' => 'produksi',
	'Class:Contract/Attribute:status/Value:production+' => 'produksi',
	'Class:Contract/Attribute:finalclass' => 'Tipe Kontrak',
	'Class:Contract/Attribute:finalclass+' => '',
));

//
// Class: CustomerContract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:CustomerContract' => 'Kontrak Pelanggan',
	'Class:CustomerContract+' => '',
	'Class:CustomerContract/Attribute:services_list' => 'Servis',
	'Class:CustomerContract/Attribute:services_list+' => 'Semua servis yang dibeli untuk kontrak ini',
	'Class:CustomerContract/Attribute:functionalcis_list' => 'CIs',
	'Class:CustomerContract/Attribute:functionalcis_list+' => 'Semua Item konfigurasi yang dicakup oleh kontrak ini',
	'Class:CustomerContract/Attribute:providercontracts_list' => 'Kontrak Provider',
	'Class:CustomerContract/Attribute:providercontracts_list+' => 'Semua kontrak provider yang melaksanakan servis untuk kontrak ini (underpinning contract)',
));

//
// Class: ProviderContract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ProviderContract' => 'Kontrak Provider',
	'Class:ProviderContract+' => '',
	'Class:ProviderContract/Attribute:functionalcis_list' => 'CI',
	'Class:ProviderContract/Attribute:functionalcis_list+' => 'Semua Item konfigurasi yang dicakup oleh kontrak ini',
	'Class:ProviderContract/Attribute:sla' => 'SLA',
	'Class:ProviderContract/Attribute:sla+' => 'Service Level Agreement',
	'Class:ProviderContract/Attribute:coverage' => 'Jam Servis',
	'Class:ProviderContract/Attribute:coverage+' => '',
));

//
// Class: lnkContactToContract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkContactToContract' => 'Kaitan Kontak --> Kontrak',
	'Class:lnkContactToContract+' => '',
	'Class:lnkContactToContract/Attribute:contract_id' => 'Kontrak',
	'Class:lnkContactToContract/Attribute:contract_id+' => '',
	'Class:lnkContactToContract/Attribute:contract_name' => 'Nama Kontrak',
	'Class:lnkContactToContract/Attribute:contract_name+' => '',
	'Class:lnkContactToContract/Attribute:contact_id' => 'Kontak',
	'Class:lnkContactToContract/Attribute:contact_id+' => '',
	'Class:lnkContactToContract/Attribute:contact_name' => 'Nama Kontak',
	'Class:lnkContactToContract/Attribute:contact_name+' => '',
));

//
// Class: lnkContractToDocument
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkContractToDocument' => 'Kaitan Kontrak --> Dokumen',
	'Class:lnkContractToDocument+' => '',
	'Class:lnkContractToDocument/Attribute:contract_id' => 'KOntrak',
	'Class:lnkContractToDocument/Attribute:contract_id+' => '',
	'Class:lnkContractToDocument/Attribute:contract_name' => 'Nama KOntrak',
	'Class:lnkContractToDocument/Attribute:contract_name+' => '',
	'Class:lnkContractToDocument/Attribute:document_id' => 'Dokumen',
	'Class:lnkContractToDocument/Attribute:document_id+' => '',
	'Class:lnkContractToDocument/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkContractToDocument/Attribute:document_name+' => '',
));

//
// Class: lnkFunctionalCIToProviderContract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkFunctionalCIToProviderContract' => 'Kaitan CI Fungsional --> KOntrak Provider',
	'Class:lnkFunctionalCIToProviderContract+' => '',
	'Class:lnkFunctionalCIToProviderContract/Attribute:providercontract_id' => 'Kontrak Provider',
	'Class:lnkFunctionalCIToProviderContract/Attribute:providercontract_id+' => '',
	'Class:lnkFunctionalCIToProviderContract/Attribute:providercontract_name' => 'Nama Kontrak Provider',
	'Class:lnkFunctionalCIToProviderContract/Attribute:providercontract_name+' => '',
	'Class:lnkFunctionalCIToProviderContract/Attribute:functionalci_id' => 'CI',
	'Class:lnkFunctionalCIToProviderContract/Attribute:functionalci_id+' => '',
	'Class:lnkFunctionalCIToProviderContract/Attribute:functionalci_name' => 'Nama CI',
	'Class:lnkFunctionalCIToProviderContract/Attribute:functionalci_name+' => '',
));

//
// Class: ServiceFamily
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ServiceFamily' => 'Keluarga Servis',
	'Class:ServiceFamily+' => '',
	'Class:ServiceFamily/Attribute:name' => 'Nama',
	'Class:ServiceFamily/Attribute:name+' => '',
	'Class:ServiceFamily/Attribute:services_list' => 'Servis',
	'Class:ServiceFamily/Attribute:services_list+' => 'Semua servis dalam kategori ini',
));

//
// Class: Service
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Service' => 'Servis',
	'Class:Service+' => '',
	'Class:Service/Attribute:name' => 'Nama',
	'Class:Service/Attribute:name+' => '',
	'Class:Service/Attribute:org_id' => 'Organisasi',
	'Class:Service/Attribute:org_id+' => '',
	'Class:Service/Attribute:organization_name' => 'Nama Organisasi',
	'Class:Service/Attribute:organization_name+' => 'Nama Umum',
	'Class:Service/Attribute:servicefamily_id' => 'servicefamily id',
	'Class:Service/Attribute:servicefamily_id+' => '',
	'Class:Service/Attribute:servicefamily_name' => 'Nama',
	'Class:Service/Attribute:servicefamily_name+' => '',
	'Class:Service/Attribute:description' => 'Deskripsi',
	'Class:Service/Attribute:description+' => '',
	'Class:Service/Attribute:documents_list' => 'Dokumen',
	'Class:Service/Attribute:documents_list+' => 'Semua dokumen terkait dengan servis ini',
	'Class:Service/Attribute:contacts_list' => 'Kontak',
	'Class:Service/Attribute:contacts_list+' => 'Semua kontak untuk servis ini',
	'Class:Service/Attribute:status' => 'Status',
	'Class:Service/Attribute:status+' => '',
	'Class:Service/Attribute:status/Value:implementation' => 'implementasi',
	'Class:Service/Attribute:status/Value:implementation+' => 'implementasi',
	'Class:Service/Attribute:status/Value:obsolete' => 'usang',
	'Class:Service/Attribute:status/Value:obsolete+' => '',
	'Class:Service/Attribute:status/Value:production' => 'produksi',
	'Class:Service/Attribute:status/Value:production+' => '',
	'Class:Service/Attribute:customercontracts_list' => 'Kontrak Pelanggan',
	'Class:Service/Attribute:customercontracts_list+' => 'Semua kontrak pelanggan yang membeli servis ini',
	'Class:Service/Attribute:servicesubcategories_list' => 'Sub Kategori Servis',
	'Class:Service/Attribute:servicesubcategories_list+' => 'Semua sub kategori untuk servis ini',
));

//
// Class: lnkDocumentToService
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDocumentToService' => 'Kaitan Dokumen --> Servis',
	'Class:lnkDocumentToService+' => '',
	'Class:lnkDocumentToService/Attribute:service_id' => 'Servis',
	'Class:lnkDocumentToService/Attribute:service_id+' => '',
	'Class:lnkDocumentToService/Attribute:service_name' => 'Nama Servis',
	'Class:lnkDocumentToService/Attribute:service_name+' => '',
	'Class:lnkDocumentToService/Attribute:document_id' => 'Dokumen',
	'Class:lnkDocumentToService/Attribute:document_id+' => '',
	'Class:lnkDocumentToService/Attribute:document_name' => 'Nama Dokumen',
	'Class:lnkDocumentToService/Attribute:document_name+' => '',
));

//
// Class: lnkContactToService
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkContactToService' => 'Kaitan Kontak --> Servis',
	'Class:lnkContactToService+' => '',
	'Class:lnkContactToService/Attribute:service_id' => 'Servis',
	'Class:lnkContactToService/Attribute:service_id+' => '',
	'Class:lnkContactToService/Attribute:service_name' => 'Nama Servis',
	'Class:lnkContactToService/Attribute:service_name+' => '',
	'Class:lnkContactToService/Attribute:contact_id' => 'Kontak',
	'Class:lnkContactToService/Attribute:contact_id+' => '',
	'Class:lnkContactToService/Attribute:contact_name' => 'Nama Kontak',
	'Class:lnkContactToService/Attribute:contact_name+' => '',
));

//
// Class: ServiceSubcategory
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ServiceSubcategory' => 'Sub Kategori Servis',
	'Class:ServiceSubcategory+' => '',
	'Class:ServiceSubcategory/Attribute:name' => 'Nama',
	'Class:ServiceSubcategory/Attribute:name+' => '',
	'Class:ServiceSubcategory/Attribute:description' => 'Deskripsi',
	'Class:ServiceSubcategory/Attribute:description+' => '',
	'Class:ServiceSubcategory/Attribute:service_id' => 'Servis',
	'Class:ServiceSubcategory/Attribute:service_id+' => '',
	'Class:ServiceSubcategory/Attribute:service_org_id' => 'Nama Organisasi',
	'Class:ServiceSubcategory/Attribute:service_org_id+' => '',
	'Class:ServiceSubcategory/Attribute:service_name' => 'Nama Servis',
	'Class:ServiceSubcategory/Attribute:service_name+' => '',
	'Class:ServiceSubcategory/Attribute:service_provider' => 'Nama Provider',
	'Class:ServiceSubcategory/Attribute:service_provider+' => 'Nama Umum',
	'Class:ServiceSubcategory/Attribute:request_type' => 'Tipe Permintaan',
	'Class:ServiceSubcategory/Attribute:request_type+' => '',
	'Class:ServiceSubcategory/Attribute:request_type/Value:incident' => 'insiden',
	'Class:ServiceSubcategory/Attribute:request_type/Value:incident+' => 'insiden',
	'Class:ServiceSubcategory/Attribute:request_type/Value:service_request' => 'permintaan servis',
	'Class:ServiceSubcategory/Attribute:request_type/Value:service_request+' => 'permintaan servis',
	'Class:ServiceSubcategory/Attribute:status' => 'Status',
	'Class:ServiceSubcategory/Attribute:status+' => '',
	'Class:ServiceSubcategory/Attribute:status/Value:implementation' => 'implementasi',
	'Class:ServiceSubcategory/Attribute:status/Value:implementation+' => 'implementasi',
	'Class:ServiceSubcategory/Attribute:status/Value:obsolete' => 'usang',
	'Class:ServiceSubcategory/Attribute:status/Value:obsolete+' => 'usang',
	'Class:ServiceSubcategory/Attribute:status/Value:production' => 'produksi',
	'Class:ServiceSubcategory/Attribute:status/Value:production+' => 'produksi',
));

//
// Class: SLA
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SLA' => 'SLA',
	'Class:SLA+' => '',
	'Class:SLA/Attribute:name' => 'Nama',
	'Class:SLA/Attribute:name+' => '',
	'Class:SLA/Attribute:description' => 'deskripsi',
	'Class:SLA/Attribute:description+' => '',
	'Class:SLA/Attribute:org_id' => 'Organisasi',
	'Class:SLA/Attribute:org_id+' => '',
	'Class:SLA/Attribute:organization_name' => 'Nama Organisasi',
	'Class:SLA/Attribute:organization_name+' => '',
	'Class:SLA/Attribute:slts_list' => 'SLTs',
	'Class:SLA/Attribute:slts_list+' => 'Semua  service level targets untuk SLA ini',
	'Class:SLA/Attribute:customercontracts_list' => 'Kontrak Pelanggan',
	'Class:SLA/Attribute:customercontracts_list+' => 'Semua Kontrak Pelanggan yang menggunakan  SLA ini',
));

//
// Class: SLT
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:SLT' => 'SLT',
	'Class:SLT+' => '',
	'Class:SLT/Attribute:name' => 'Nama',
	'Class:SLT/Attribute:name+' => '',
	'Class:SLT/Attribute:priority' => 'Prioritas',
	'Class:SLT/Attribute:priority+' => '',
	'Class:SLT/Attribute:priority/Value:1' => 'kritis',
	'Class:SLT/Attribute:priority/Value:1+' => 'kritis',
	'Class:SLT/Attribute:priority/Value:2' => 'tinggi',
	'Class:SLT/Attribute:priority/Value:2+' => 'tinggi',
	'Class:SLT/Attribute:priority/Value:3' => 'sedang',
	'Class:SLT/Attribute:priority/Value:3+' => 'sedang',
	'Class:SLT/Attribute:priority/Value:4' => 'rendah',
	'Class:SLT/Attribute:priority/Value:4+' => 'rendah',
	'Class:SLT/Attribute:request_type' => 'Tipe Permintaan',
	'Class:SLT/Attribute:request_type+' => '',
	'Class:SLT/Attribute:request_type/Value:incident' => 'insiden',
	'Class:SLT/Attribute:request_type/Value:incident+' => 'insiden',
	'Class:SLT/Attribute:request_type/Value:service_request' => 'permintan servis',
	'Class:SLT/Attribute:request_type/Value:service_request+' => 'permintan servis',
	'Class:SLT/Attribute:metric' => 'Metrik',
	'Class:SLT/Attribute:metric+' => '',
	'Class:SLT/Attribute:metric/Value:tto' => 'TTO',
	'Class:SLT/Attribute:metric/Value:tto+' => 'TTO',
	'Class:SLT/Attribute:metric/Value:ttr' => 'TTR',
	'Class:SLT/Attribute:metric/Value:ttr+' => 'TTR',
	'Class:SLT/Attribute:value' => 'Nilai',
	'Class:SLT/Attribute:value+' => '',
	'Class:SLT/Attribute:unit' => 'Unit',
	'Class:SLT/Attribute:unit+' => '',
	'Class:SLT/Attribute:unit/Value:hours' => 'Jam',
	'Class:SLT/Attribute:unit/Value:hours+' => 'Jam',
	'Class:SLT/Attribute:unit/Value:minutes' => 'menit',
	'Class:SLT/Attribute:unit/Value:minutes+' => 'menit',
));

//
// Class: lnkSLAToSLT
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkSLAToSLT' => 'Kaitan SLA --> SLT',
	'Class:lnkSLAToSLT+' => '',
	'Class:lnkSLAToSLT/Attribute:sla_id' => 'SLA',
	'Class:lnkSLAToSLT/Attribute:sla_id+' => '',
	'Class:lnkSLAToSLT/Attribute:sla_name' => 'Nama SLA',
	'Class:lnkSLAToSLT/Attribute:sla_name+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_id' => 'SLT',
	'Class:lnkSLAToSLT/Attribute:slt_id+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_name' => 'Nama SLT',
	'Class:lnkSLAToSLT/Attribute:slt_name+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_metric' => 'Metrik',
	'Class:lnkSLAToSLT/Attribute:slt_metric+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_request_type' => 'Tipe Permintaan',
	'Class:lnkSLAToSLT/Attribute:slt_request_type+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_ticket_priority' => 'Prioritas',
	'Class:lnkSLAToSLT/Attribute:slt_ticket_priority+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_value' => 'Nilai',
	'Class:lnkSLAToSLT/Attribute:slt_value+' => '',
	'Class:lnkSLAToSLT/Attribute:slt_value_unit' => 'Unit',
	'Class:lnkSLAToSLT/Attribute:slt_value_unit+' => '',
));

//
// Class: lnkCustomerContractToService
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkCustomerContractToService' => 'Kaitan Kontrak Pelanggan --> Servis',
	'Class:lnkCustomerContractToService+' => '',
	'Class:lnkCustomerContractToService/Attribute:customercontract_id' => 'Kontrak Pelanggan',
	'Class:lnkCustomerContractToService/Attribute:customercontract_id+' => '',
	'Class:lnkCustomerContractToService/Attribute:customercontract_name' => 'Nama Kontrak Pelanggan',
	'Class:lnkCustomerContractToService/Attribute:customercontract_name+' => '',
	'Class:lnkCustomerContractToService/Attribute:service_id' => 'Servis',
	'Class:lnkCustomerContractToService/Attribute:service_id+' => '',
	'Class:lnkCustomerContractToService/Attribute:service_name' => 'Nama Servis',
	'Class:lnkCustomerContractToService/Attribute:service_name+' => '',
	'Class:lnkCustomerContractToService/Attribute:sla_id' => 'SLA',
	'Class:lnkCustomerContractToService/Attribute:sla_id+' => '',
	'Class:lnkCustomerContractToService/Attribute:sla_name' => 'Nama SLA',
	'Class:lnkCustomerContractToService/Attribute:sla_name+' => '',
));

//
// Class: lnkCustomerContractToProviderContract
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkCustomerContractToProviderContract' => 'Kaitan Kontrak Pelanggan / Kontrak Provider',
	'Class:lnkCustomerContractToProviderContract+' => '',
	'Class:lnkCustomerContractToProviderContract/Attribute:customercontract_id' => 'Kontrak Pelanggan',
	'Class:lnkCustomerContractToProviderContract/Attribute:customercontract_id+' => '',
	'Class:lnkCustomerContractToProviderContract/Attribute:customercontract_name' => 'Nama Kontrak Pelanggan',
	'Class:lnkCustomerContractToProviderContract/Attribute:customercontract_name+' => '',
	'Class:lnkCustomerContractToProviderContract/Attribute:providercontract_id' => 'Kontrak Provider',
	'Class:lnkCustomerContractToProviderContract/Attribute:providercontract_id+' => '',
	'Class:lnkCustomerContractToProviderContract/Attribute:providercontract_name' => 'Nama Kontrak Provider',
	'Class:lnkCustomerContractToProviderContract/Attribute:providercontract_name+' => '',
));

//
// Class: lnkCustomerContractToFunctionalCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkCustomerContractToFunctionalCI' => 'Kaitan Kontrak Pelanggan --> CI Fungsional',
	'Class:lnkCustomerContractToFunctionalCI+' => '',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:customercontract_id' => 'Kontrak Pelanggan',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:customercontract_id+' => '',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:customercontract_name' => 'Nama Kontrak Pelanggan',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:customercontract_name+' => '',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:functionalci_id' => 'CI',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:functionalci_name' => 'Nama CI',
	'Class:lnkCustomerContractToFunctionalCI/Attribute:functionalci_name+' => '',
));

//
// Class: DeliveryModel
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:DeliveryModel' => 'Model Deliveri',
	'Class:DeliveryModel+' => '',
	'Class:DeliveryModel/Attribute:name' => 'Nama',
	'Class:DeliveryModel/Attribute:name+' => '',
	'Class:DeliveryModel/Attribute:org_id' => 'Organisasi',
	'Class:DeliveryModel/Attribute:org_id+' => '',
	'Class:DeliveryModel/Attribute:organization_name' => 'Nama Organisasi',
	'Class:DeliveryModel/Attribute:organization_name+' => '',
	'Class:DeliveryModel/Attribute:description' => 'Deskripsi',
	'Class:DeliveryModel/Attribute:description+' => '',
	'Class:DeliveryModel/Attribute:contacts_list' => 'Kontak',
	'Class:DeliveryModel/Attribute:contacts_list+' => 'Semua kontak (Tim dan Personil untuk model deliveri ini',
	'Class:DeliveryModel/Attribute:customers_list' => 'Pelanggan',
	'Class:DeliveryModel/Attribute:customers_list+' => 'Semua pelanggan yang mempunyai model deliveri ini',
));

//
// Class: lnkDeliveryModelToContact
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:lnkDeliveryModelToContact' => 'Kaitan Model Deliveri --> Kontak',
	'Class:lnkDeliveryModelToContact+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:deliverymodel_id' => 'Model Deliveri',
	'Class:lnkDeliveryModelToContact/Attribute:deliverymodel_id+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:deliverymodel_name' => 'Nama Model Deliveri',
	'Class:lnkDeliveryModelToContact/Attribute:deliverymodel_name+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:contact_id' => 'Kontak',
	'Class:lnkDeliveryModelToContact/Attribute:contact_id+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:contact_name' => 'Nama Kontak',
	'Class:lnkDeliveryModelToContact/Attribute:contact_name+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:role_id' => 'Peran',
	'Class:lnkDeliveryModelToContact/Attribute:role_id+' => '',
	'Class:lnkDeliveryModelToContact/Attribute:role_name' => 'Nam Peran',
	'Class:lnkDeliveryModelToContact/Attribute:role_name+' => '',
));

//
// Class: Rack
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Rack' => 'Rak',
	'Class:Rack+' => '',
	'Class:Rack/Attribute:nb_u' => 'Unit Rak',
	'Class:Rack/Attribute:nb_u+' => '',
	'Class:Rack/Attribute:device_list' => 'Perangkat',
	'Class:Rack/Attribute:device_list+' => 'Semua perangkat fisik dalam rak ini',
	'Class:Rack/Attribute:enclosure_list' => 'Enklosur',
	'Class:Rack/Attribute:enclosure_list+' => 'Semua Enklosur dalam rak ini',
));


//
// Class: TelephonyCI
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:TelephonyCI' => 'Teleponi CI',
	'Class:TelephonyCI+' => '',
	'Class:TelephonyCI/Attribute:phonenumber' => 'Nomor Telepon',
	'Class:TelephonyCI/Attribute:phonenumber+' => '',
));

//
// Class: Phone
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Phone' => 'Telepon',
	'Class:Phone+' => '',
));

//
// Class: MobilePhone
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:MobilePhone' => 'Telepon Seluler',
	'Class:MobilePhone+' => '',
	'Class:MobilePhone/Attribute:imei' => 'IMEI',
	'Class:MobilePhone/Attribute:imei+' => '',
	'Class:MobilePhone/Attribute:hw_pin' => 'PIN Hardware ',
	'Class:MobilePhone/Attribute:hw_pin+' => '',
));

//
// Class: IPPhone
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:IPPhone' => 'Telepon IP',
	'Class:IPPhone+' => '',
));

//
// Class: Tablet
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Tablet' => 'Tablet',
	'Class:Tablet+' => '',
));


//
// Class: Enclosure
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:Enclosure' => 'Enklosur',
	'Class:Enclosure+' => '',
	'Class:Enclosure/Attribute:rack_id' => 'Rak',
	'Class:Enclosure/Attribute:rack_id+' => '',
	'Class:Enclosure/Attribute:rack_name' => 'Nama Rak',
	'Class:Enclosure/Attribute:rack_name+' => '',
	'Class:Enclosure/Attribute:nb_u' => 'Unit Rak',
	'Class:Enclosure/Attribute:nb_u+' => '',
	'Class:Enclosure/Attribute:device_list' => 'Perangkat',
	'Class:Enclosure/Attribute:device_list+' => 'Semua Perangkat dalam Enklosur ini',
));

//
// Application Menu
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
'Menu:Catalogs' => 'Katalog',
	'Menu:Catalogs+' => 'Tipe Data',
	'Menu:Audit' => 'Audit',
	'Menu:Audit+' => 'Audit',
	'Menu:Organization' => 'Organisasi',
	'Menu:Organization+' => 'Semua Organisasi',
	'Menu:Application' => 'Aplikasi',
	'Menu:Application+' => 'Semua Aplikasi',
	'Menu:DBServer' => 'Server Database',
	'Menu:DBServer+' => 'Server Database',
	'Menu:ConfigManagement' => 'Manajemen Konfigurasi',
	'Menu:ConfigManagement+' => 'Manajemen Konfigurasi',
	'Menu:ConfigManagementOverview' => 'Ikhtisar',
	'Menu:ConfigManagementOverview+' => 'Ikhtisar',
	'Menu:Contact' => 'Kontak',
	'Menu:Contact+' => 'Kontak',
	'Menu:Contact:Count' => '%1$d kontak',
	'Menu:Person' => 'Personil',
	'Menu:Person+' => 'Semua Personil',
	'Menu:Team' => 'Tim',
	'Menu:Team+' => 'Semua Tim',
	'Menu:Document' => 'Dokumen',
	'Menu:Document+' => 'Semua Dokumen',
	'Menu:Location' => 'Lokasi',
	'Menu:Location+' => 'Semua Lokasi',
	'Menu:ConfigManagementCI' => 'Item Konfigurasi',
	'Menu:ConfigManagementCI+' => 'Item Konfigurasi',
	'Menu:BusinessProcess' => 'Proses Bisnis',
	'Menu:BusinessProcess+' => 'Semua Proses Bisnis',
	'Menu:ApplicationSolution' => 'Solusi Aplikasi',
	'Menu:ApplicationSolution+' => 'Semua Solusi Aplikasi',
	'Menu:ConfigManagementSoftware' => 'Manajemen Aplikasi',
	'Menu:Licence' => 'Lisensi',
	'Menu:Licence+' => 'Semua Lisensi',
	'Menu:Patch' => 'Patches',
	'Menu:Patch+' => 'Semua patches',
	'Menu:ApplicationInstance' => 'Software Terinstall ',
	'Menu:ApplicationInstance+' => 'Server Aplikasi dan Database',
	'Menu:ConfigManagementHardware' => 'Manajemen Infrastruktur',
	'Menu:Subnet' => 'Subnet',
	'Menu:Subnet+' => 'Semua subnet',
	'Menu:NetworkDevice' => 'Perangkat Jaringan',
	'Menu:NetworkDevice+' => 'Semua Perangkat Jaringan',
	'Menu:Server' => 'Server',
	'Menu:Server+' => 'Semua servers',
	'Menu:Printer' => 'Printer',
	'Menu:Printer+' => 'Semua Printer',
	'Menu:MobilePhone' => 'Telepon Seluler',
	'Menu:MobilePhone+' => 'Semua telepon seluler',
	'Menu:PC' => 'Komputer Personal',
	'Menu:PC+' => 'Semua Komputer Personal',
	'Menu:NewContact' => 'Kontak Baru',
	'Menu:NewContact+' => 'Kontak Baru',
	'Menu:SearchContacts' => 'Telusuri Kontak',
	'Menu:SearchContacts+' => 'Telusuri Kontak',
	'Menu:NewCI' => 'CI Baru',
	'Menu:NewCI+' => 'CI Baru',
	'Menu:SearchCIs' => 'Telusuri CI',
	'Menu:SearchCIs+' => 'Telusuri CI',
	'Menu:ConfigManagement:Devices' => 'Perangkat',
	'Menu:ConfigManagement:AllDevices' => 'Infrastruktur',
	'Menu:ConfigManagement:virtualization' => 'Virtualisasi',
	'Menu:ConfigManagement:EndUsers' => 'Perangkat pengguna akhir',
	'Menu:ConfigManagement:SWAndApps' => 'Software dan aplikasi',
	'Menu:ConfigManagement:Misc' => 'Lain-lainnya',
	'Menu:Group' => 'Kelompok CI',
	'Menu:Group+' => 'Kelompok CI',
	'Menu:ConfigManagement:Shortcuts' => 'Shortcut',
	'Menu:ConfigManagement:AllContacts' => 'Semua kontak: %1$d',
	'Menu:Typology' => 'Konfigurasi tipologi',
	'Menu:Typology+' => 'Konfigurasi tipologi',
	'Menu:OSVersion' => 'Versi OS',
	'Menu:OSVersion+' => '',
	'Menu:Software' => 'Katalog Software',
	'Menu:Software+' => 'Katalog Software',
'UI_WelcomeMenu_AllConfigItems' => 'Summary',
'Menu:ConfigManagement:Typology' => 'Typology configuration',

));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
'Menu:ServiceManagement' => 'Manajemen Servis',
'Menu:ServiceManagement+' => 'Ikhtisar Manajemen Servis',
'Menu:Service:Overview' => 'Ikhtisar',
'Menu:Service:Overview+' => '',
'UI-ServiceManagementMenu-ContractsBySrvLevel' => 'Kontrak per level servis',
'UI-ServiceManagementMenu-ContractsByStatus' => 'Kontrak per Status',
'UI-ServiceManagementMenu-ContractsEndingIn30Days' => 'Akhir kontrak kurang dari 30 hari lagi',

'Menu:ServiceType' => 'Tipe Servis',
'Menu:ServiceType+' => 'Tipe Servis',
'Menu:ProviderContract' => 'Kontrak Provider',
'Menu:ProviderContract+' => 'Kontrak Provider',
'Menu:CustomerContract' => 'Kontrak Pelanggan',
'Menu:CustomerContract+' => 'Kontrak Pelanggan',
'Menu:ServiceSubcategory' => 'Sub Kategori Servis',
'Menu:ServiceSubcategory+' => 'Sub Kategori Servis',
'Menu:Service' => 'Servis',
'Menu:Service+' => 'Servis',
'Menu:ServiceElement' => 'Elemen Servis',
'Menu:ServiceElement+' => 'Elemen Servis',
'Menu:SLA' => 'SLAs',
'Menu:SLA+' => 'Service Level Agreements',
'Menu:SLT' => 'SLTs',
'Menu:SLT+' => 'Service Level Targets',
'Menu:DeliveryModel' => 'Model Deliveri',
'Menu:DeliveryModel+' => 'Model Deliveri',

));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Menu:RequestManagement' => 'Helpdesk',
	'Menu:RequestManagement+' => 'Helpdesk',
	'Menu:RequestManagementProvider' => 'Provider Helpdesk',
	'Menu:RequestManagementProvider+' => 'Provider Helpdesk ',
	'Menu:UserRequest:Provider' => 'Permintaan terbuka yang ditransfer ke provider',
	'Menu:UserRequest:Provider+' => 'Permintaan terbuka yang ditransfer ke provider',
	'Menu:UserRequest:Overview' => 'Ikhtisar',
	'Menu:UserRequest:Overview+' => 'Ikhtisar',
	'Menu:NewUserRequest' => 'Permintaan pengguna Baru',
	'Menu:NewUserRequest+' => 'Buat Tiket baru permintaan pengguna',
	'Menu:SearchUserRequests' => 'Telusuri Permintaan Pengguna',
	'Menu:SearchUserRequests+' => 'Telusuri tiket permintaan pengguna',
	'Menu:UserRequest:Shortcuts' => 'Shortcuts',
	'Menu:UserRequest:Shortcuts+' => '',
	'Menu:UserRequest:MyRequests' => 'Permintaan yang disematkan pada saya',
	'Menu:UserRequest:MyRequests+' => 'Permintaan yang disematkan pada saya (sebagai Agen)',
	'Menu:UserRequest:MySupportRequests' => "Panggilan bantuan saya",
	'Menu:UserRequest:MySupportRequests+' => "Panggilan bantuan saya",
	'Menu:UserRequest:EscalatedRequests' => 'Permintaan Penting',
	'Menu:UserRequest:EscalatedRequests+' => 'Permintaan Penting',
	'Menu:UserRequest:OpenRequests' => 'Semua Permintaan Terbuka',
	'Menu:UserRequest:OpenRequests+' => 'Semua Permintaan Terbuka',
	'UI:WelcomeMenu:MyAssignedCalls' => 'Permintaan yang disematkan pada saya',
	'UI-RequestManagementOverview-RequestByType-last-14-days' => 'Permintaan 14 hari terakhir per tipe',
	'UI-RequestManagementOverview-Last-14-days' => 'Jumlah permintaan 14 hari terakhir',
	'UI-RequestManagementOverview-OpenRequestByStatus' => 'Permintaan terbuka per  status',
	'UI-RequestManagementOverview-OpenRequestByAgent' => 'Permintaan terbuka per agen',
	'UI-RequestManagementOverview-OpenRequestByType' => 'Permintaan terbuka per tipe',
	'UI-RequestManagementOverview-OpenRequestByCustomer' => 'Permintaan terbuka per pelanggan',
	'Class:UserRequest:KnownErrorList' => 'Known Errors',
));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Attachments:TabTitle_Count' => 'Lampiran (%1$d)',
	'Attachments:EmptyTabTitle' => 'Lampiran',
	'Attachments:FieldsetTitle' => 'Lampiran',
	'Attachments:DeleteBtn' => 'Hapus',
	'Attachments:History_File_Added' => 'Lampiran %1$s ditambahkan.',
	'Attachments:History_File_Removed' => 'Lampiran %1$s dihapus.',
	'Attachments:AddAttachment' => 'Tambah Lampiran: ',
	'Attachments:UploadNotAllowedOnThisSystem' => 'Unggah File TIDAK diijinkan pada sistem ini.',
	'Attachment:Max_Go' => '(Ukuran Maksimum File: %1$s Go)',
	'Attachment:Max_Mo' => '(Ukuran Maksimum File: %1$s Mo)',
	'Attachment:Max_Ko' => '(Ukuran Maksimum File: %1$s Ko)',
	'Attachments:NoAttachment' => 'Tidak Ada Lampiran. ',
	'Attachments:PreviewNotAvailable' => 'Preview tidak tersedia pada tipe lampiran ini.',
));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:UserExternal' => 'Pengguna Eksternal',
	'Class:UserExternal+' => 'Pengguna diotentifikasi diluar BMKGSoft',
));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:UserLocal' => 'Pengguna BMKGSoft',
	'Class:UserLocal+' => 'Pengguna diotentifikasi oleh BMKGSoft',
	'Class:UserLocal/Attribute:password' => 'Kata Kunci',
	'Class:UserLocal/Attribute:password+' => 'Teks untuk otentifikasi pengguna',
));

//
// Class: Release & Deployment
//

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Menu:ReleaseDeploymentManagement' => 'Manajemen Rilis & Deployment',
	'Menu:ReleaseDeploymentManagement+' => 'Manajemen Rilis & Deployment',
	'Menu:NewReleaseDeployment' => 'Rilis Baru',
	'Menu:NewReleaseDeployment+' => '',
	'Menu:ListReleaseDeployment' => 'Semua Rilis',
	'Menu:ListReleaseDeployment+' => '',
));

Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Class:ReleaseDeployment' => 'Manajemen Rilis & Deployment',
	'Class:ReleaseDeployment+' => '',
	'Class:ReleaseDeployment/Attribute:status' => 'Status',
	'Class:ReleaseDeployment/Attribute:status+' => '',
	'Class:ReleaseDeployment/Attribute:status/Value:new' => 'New',
	'Class:ReleaseDeployment/Attribute:status/Value:new+' => '',
	'Class:ReleaseDeployment/Attribute:status/Value:inprogress' => 'In Progress',
	'Class:ReleaseDeployment/Attribute:status/Value:inprogress+' => '',
	'Class:ReleaseDeployment/Attribute:status/Value:complete' => 'Complete',
	'Class:ReleaseDeployment/Attribute:status/Value:complete+' => '',
	'Class:ReleaseDeployment/Attribute:status/Value:fail' => 'Fail',
	'Class:ReleaseDeployment/Attribute:status/Value:fail+' => '',
	'Class:ReleaseDeployment/Attribute:status/Value:rollback' => 'Rollback',
	'Class:ReleaseDeployment/Attribute:status/Value:rollback+' => '',		
	'Class:ReleaseDeployment/Error:CannotAssignParentReleaseIdToSelf' => 'Cannot assign the Parent release to the release itself',			

	'Class:ReleaseDeployment/Attribute:titledeploymentprocess' => 'Judul',
	'Class:ReleaseDeployment/Attribute:descriptiondeploymentprocess' => 'Deskripsi',
	'Class:ReleaseDeployment/Attribute:filedeploymentprocess' => 'File',
	'Class:ReleaseDeployment/Attribute:startdatedeploymentprocess' => 'Start Date',
	'Class:ReleaseDeployment/Attribute:duedatedeploymentprocess' => 'Due Date',
	'Class:ReleaseDeployment/Attribute:completeddatedeploymentprocess' => 'Completed Date',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess' => 'Status',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess+' => '',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:review' => 'Review',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:review+' => '',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:approved' => 'Approved',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:approved+' => '',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:complete' => 'Complete',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:complete+' => '',
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:fail' => 'Fail', 
	'Class:ReleaseDeployment/Attribute:statusdeploymentprocess/Value:fail+' => '',
	'Class:ReleaseDeployment/Attribute:logdeploymentprocess' => 'Log',
	
	'Class:ReleaseDeployment/Attribute:titletrainingprogram' => 'Judul',
	'Class:ReleaseDeployment/Attribute:descriptiontrainingprogram' => 'Deskripsi',
	'Class:ReleaseDeployment/Attribute:filetrainingprogram' => 'File',
	'Class:ReleaseDeployment/Attribute:startdatetrainingprogram' => 'Start Date',
	'Class:ReleaseDeployment/Attribute:duedatetrainingprogram' => 'Due Date',
	'Class:ReleaseDeployment/Attribute:completeddatetrainingprogram' => 'Completed Date',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram' => 'Status',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram+' => '',		
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:review' =>'Review',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:review+' =>'',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:canceled' =>'Canceled',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:canceled+' =>'',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:scheduled' =>'Scheduled',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:scheduled+' =>'',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:complete' =>'Complete',
	'Class:ReleaseDeployment/Attribute:statustrainingprogram/Value:complete+' =>'',
	'Class:ReleaseDeployment/Attribute:logtrainingprogram' => 'Log',
	
	'Class:ReleaseDeployment/Attribute:titlerollbackaction' => 'Judul',
	'Class:ReleaseDeployment/Attribute:descriptionrollbackaction' => 'Deskripsi',
	'Class:ReleaseDeployment/Attribute:filerollbackaction' => 'File',
	'Class:ReleaseDeployment/Attribute:startdaterollbackaction' => 'Start Date',
	'Class:ReleaseDeployment/Attribute:duedaterollbackaction' => 'Due Date',
	'Class:ReleaseDeployment/Attribute:completeddaterollbackaction' => 'Completed Date',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction' => 'Status',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction+' => '',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:aborted' =>'Aborted',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:aborted+' =>'',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:rejected' =>'Rejected',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:rejected+' =>'',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:scheduled' =>'Scheduled',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:scheduled+' =>'',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:approved' =>'Approved',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:approved+' =>'',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:executed' =>'Executed',
	'Class:ReleaseDeployment/Attribute:statusrollbackaction/Value:executed+' =>'',
	'Class:ReleaseDeployment/Attribute:logrollbackaction' => 'Log',		
));

// Fieldset translation
Dict::Add('ID ID', 'Indonesian', 'Indonesian', array(
	'Ticket:deploymentprocess' => 'Proses Deployment',
	'Ticket:trainingprogram' => 'Program Training',
	'Ticket:rollbackaction' => 'Aksi Rollback',
));

?>
