<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    public $authorName;

    public function rules(): array
    {
        return [
            [['id', 'year'], 'integer'],
            [['title', 'isbn', 'description', 'authorName'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Book::find()->with('authors');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['year' => $this->year]);
        $query->andFilterWhere(['like', '{{%book}}.title', $this->title]);
        $query->andFilterWhere(['like', '{{%book}}.isbn', $this->isbn]);

        if (!empty($this->authorName)) {
            $query->joinWith('authors')
                ->andWhere([
                    'or',
                    ['like', '{{%author}}.first_name', $this->authorName],
                    ['like', '{{%author}}.last_name', $this->authorName],
                    ['like', '{{%author}}.middle_name', $this->authorName],
                ])
                ->distinct();
        }

        return $dataProvider;
    }
}
