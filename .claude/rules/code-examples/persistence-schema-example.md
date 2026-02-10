---
paths: "**/Persistence/**/*.schema.xml"
---

**Database Schema - Main Entity Table**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModule\Persistence" package="src.Orm.Zed.ExampleModule.Persistence">

    <table name="spy_example_entity" idMethod="native" allowPkInsert="true">
        <column name="id_example_entity" required="true" type="INTEGER" primaryKey="true" autoIncrement="true"/>
        <column name="name" required="true" type="VARCHAR" size="255" description="The name of an entity."/>
        <column name="is_active" required="true" default="false" type="BOOLEAN" description="A boolean flag indicating if an entity is currently active."/>
        <column name="status" required="true" type="ENUM" valueSet="pending, approved, rejected" description="The status of an entity."/>
        <column name="example_key" required="true" type="VARCHAR" size="255" description="A unique key for an example entity."/>
        <column name="description" required="false" type="LONGVARCHAR" default="NULL" description="A description of an entity."/>

        <behavior name="timestampable"/>

        <unique name="spy_example_entity-example_key">
            <unique-column name="example_key"/>
        </unique>

        <index name="spy_example_entity-is_active">
            <index-column name="is_active"/>
        </index>

        <id-method-parameter value="spy_example_entity_pk_seq"/>
    </table>

</database>
```

**Database Schema - Junction Table (Many-to-Many)**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModule\Persistence" package="src.Orm.Zed.ExampleModule.Persistence">

    <table name="spy_example_entity_to_product" idMethod="native" allowPkInsert="true">
        <column name="id_example_entity_to_product" required="true" type="INTEGER" primaryKey="true" autoIncrement="true"/>
        <column name="fk_example_entity" required="true" type="INTEGER"/>
        <column name="fk_product_abstract" required="true" type="INTEGER"/>
        <column name="position" required="true" type="INTEGER" default="0" description="The position or order of an item in a list."/>

        <foreign-key name="spy_example_entity_to_product-fk_example_entity" foreignTable="spy_example_entity" onDelete="CASCADE">
            <reference local="fk_example_entity" foreign="id_example_entity"/>
        </foreign-key>

        <foreign-key name="spy_example_entity_to_product-fk_product_abstract" foreignTable="spy_product_abstract" onDelete="CASCADE">
            <reference local="fk_product_abstract" foreign="id_product_abstract"/>
        </foreign-key>

        <unique name="spy_example_entity_to_product-unique-pair">
            <unique-column name="fk_example_entity"/>
            <unique-column name="fk_product_abstract"/>
        </unique>

        <index name="spy_example_entity_to_product-fk_example_entity">
            <index-column name="fk_example_entity"/>
        </index>

        <index name="spy_example_entity_to_product-fk_product_abstract">
            <index-column name="fk_product_abstract"/>
        </index>

        <id-method-parameter value="spy_example_entity_to_product_pk_seq"/>
    </table>

</database>
```

**Database Schema - Localized Data Table**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModule\Persistence" package="src.Orm.Zed.ExampleModule.Persistence">

    <table name="spy_example_entity_localized" idMethod="native" allowPkInsert="true" identifierQuoting="true">
        <column name="id_example_entity_localized" required="true" type="INTEGER" primaryKey="true" autoIncrement="true"/>
        <column name="fk_example_entity" required="true" type="INTEGER"/>
        <column name="fk_locale" required="true" type="INTEGER"/>
        <column name="name" required="true" type="VARCHAR" size="255" description="The localized name of an entity."/>
        <column name="description" required="false" type="LONGVARCHAR" default="NULL" description="The localized description of an entity."/>
        <column name="meta_title" required="false" type="VARCHAR" default="NULL" size="255" description="The meta title of a page for SEO purposes."/>
        <column name="meta_keywords" required="false" type="LONGVARCHAR" default="NULL" description="The meta keywords of a page for SEO purposes."/>
        <column name="meta_description" required="false" type="LONGVARCHAR" default="NULL" description="The meta description of a page for SEO purposes."/>

        <behavior name="timestampable"/>

        <foreign-key name="spy_example_entity_localized-fk_example_entity" foreignTable="spy_example_entity" onDelete="CASCADE">
            <reference local="fk_example_entity" foreign="id_example_entity"/>
        </foreign-key>

        <foreign-key name="spy_example_entity_localized-fk_locale" foreignTable="spy_locale">
            <reference local="fk_locale" foreign="id_locale"/>
        </foreign-key>

        <unique name="spy_example_entity_localized-unique-locale">
            <unique-column name="fk_example_entity"/>
            <unique-column name="fk_locale"/>
        </unique>

        <index name="spy_example_entity_localized-fk_example_entity">
            <index-column name="fk_example_entity"/>
        </index>

        <index name="spy_example_entity_localized-fk_locale">
            <index-column name="fk_locale"/>
        </index>

        <id-method-parameter value="spy_example_entity_localized_pk_seq"/>
    </table>

</database>
```

**Database Schema - Storage Table (Redis/Elasticsearch)**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModuleStorage\Persistence" package="src.Orm.Zed.ExampleModuleStorage.Persistence">

    <table name="spy_example_entity_storage" idMethod="native" allowPkInsert="true" identifierQuoting="true">
        <column name="id_example_entity_storage" required="true" type="BIGINT" autoIncrement="true" primaryKey="true"/>
        <column name="fk_example_entity" required="true" type="INTEGER"/>
        <column name="data" required="false" type="LONGVARCHAR" description="The JSON data stored for caching purposes."/>
        <column name="store" required="true" type="VARCHAR" size="128" description="The store identifier."/>
        <column name="locale" required="true" type="VARCHAR" size="16" description="The locale identifier."/>
        <column name="key" required="true" type="VARCHAR" size="1024" description="The storage key used to identify the cached data."/>
        <column name="alias_keys" type="LONGVARCHAR" description="The alias keys for the storage entry."/>

        <unique name="spy_example_entity_storage-unique-key">
            <unique-column name="key"/>
        </unique>

        <index name="spy_example_entity_storage-fk_example_entity">
            <index-column name="fk_example_entity"/>
        </index>

        <behavior name="synchronization">
            <parameter name="resource" value="example_entity"/>
            <parameter name="store" required="true"/>
            <parameter name="locale" required="true"/>
            <parameter name="key_suffix_column" value="fk_example_entity"/>
            <parameter name="queue_group" value="sync.storage.example"/>
        </behavior>

        <behavior name="timestampable"/>

        <id-method-parameter value="spy_example_entity_storage_pk_seq"/>
    </table>

</database>
```

**Database Schema - Column Extension (Cross-Module)**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModule\Persistence" package="src.Orm.Zed.ExampleModule.Persistence">

    <table name="spy_customer" idMethod="native" allowPkInsert="true">
        <column name="example_reference" required="false" type="VARCHAR" size="255" description="Reference to an example entity."/>
        <column name="is_example_enabled" required="true" default="false" type="BOOLEAN" description="A flag indicating if example feature is enabled."/>

        <index name="spy_customer-example_reference">
            <index-column name="example_reference"/>
        </index>
    </table>

</database>
```

**Database Schema - UUID Behavior**
```xml
<?xml version="1.0"?>
<database xmlns="spryker:schema-01" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="spryker:schema-01 https://static.spryker.com/schema-01.xsd" name="zed" namespace="Orm\Zed\ExampleModule\Persistence" package="src.Orm.Zed.ExampleModule.Persistence">

    <table name="spy_example_entity" idMethod="native" allowPkInsert="true">
        <column name="uuid" required="false" type="VARCHAR" size="255" description="A Universally Unique Identifier for an entity."/>

        <unique name="spy_example_entity-unique-uuid">
            <unique-column name="uuid"/>
        </unique>

        <behavior name="uuid">
            <parameter name="key_prefix" value="example_entity"/>
            <parameter name="key_columns" value="id_example_entity"/>
        </behavior>
    </table>

</database>
```
