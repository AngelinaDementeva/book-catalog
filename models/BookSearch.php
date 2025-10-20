<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    public $authorName;

    public function rules()
    {
        return [
            [['id', 'publication_year'], 'integer'],
            [['title', 'description', 'isbn', 'cover_image', 'authorName'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Book::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'publication_year' => $this->publication_year,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'isbn', $this->isbn])
            ->andFilterWhere(['like', 'cover_image', $this->cover_image]);

        // Фильтр по автору
        if ($this->authorName) {
            $query->joinWith('authors')
                ->andFilterWhere(['like', 'authors.full_name', $this->authorName]);
        }

        return $dataProvider;
    }
}
