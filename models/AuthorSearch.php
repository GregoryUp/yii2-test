<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

class AuthorSearch extends Author
{
    public function rules(): array
    {
        return [
            [['id'], 'integer'],
            [['first_name', 'last_name', 'middle_name'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $bookCountSubquery = new Expression(
            '(SELECT COUNT(*) FROM {{%book_author}} WHERE {{%book_author}}.author_id = {{%author}}.id)'
        );

        $query = Author::find()
            ->select(['{{%author}}.*', 'book_count' => $bookCountSubquery]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'first_name',
                    'last_name',
                    'middle_name',
                    'book_count' => [
                        'asc' => ['book_count' => SORT_ASC],
                        'desc' => ['book_count' => SORT_DESC],
                        'label' => 'Кол-во книг',
                    ],
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'first_name', $this->first_name]);
        $query->andFilterWhere(['like', 'last_name', $this->last_name]);
        $query->andFilterWhere(['like', 'middle_name', $this->middle_name]);

        return $dataProvider;
    }
}
