<?php
namespace CurrencyRates\ORM;
use Bitrix\Main\Entity;
class CurrencyRateTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'currency_rates';
    }

    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\StringField('CODE', array(
                'required' => true,
                'validation' => function () {
                    return array(
                        new Entity\Validator\Length(null, 3)
                    );
                }
            )),
            new Entity\DatetimeField('DATE', array(
                'required' => true
            )),
            new Entity\FloatField('COURSE', array(
                'required' => true
            ))
        );
    }
}
?>