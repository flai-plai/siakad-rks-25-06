<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "courses".
 *
 * @property int $id
 * @property int $study_program_id
 * @property string $code
 * @property string $name
 * @property int $credit
 * @property int $semester
 * @property int $is_practice
 * @property string|null $created_at
 *
 * @property AssessmentComponents[] $assessmentComponents
 * @property CourseEnrollments[] $courseEnrollments
 * @property Schedules[] $schedules
 * @property StudyPrograms $studyProgram
 */
class Courses extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'courses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_practice'], 'default', 'value' => 0],
            [['study_program_id', 'code', 'name', 'credit', 'semester'], 'required'],
            [['study_program_id', 'credit', 'semester', 'is_practice'], 'integer'],
            [['created_at'], 'safe'],
            [['code'], 'string', 'max' => 30],
            [['name'], 'string', 'max' => 180],
            [['study_program_id', 'code'], 'unique', 'targetAttribute' => ['study_program_id', 'code']],
            [['study_program_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyPrograms::class, 'targetAttribute' => ['study_program_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_program_id' => 'Study Program ID',
            'code' => 'Code',
            'name' => 'Name',
            'credit' => 'Credit',
            'semester' => 'Semester',
            'is_practice' => 'Is Practice',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[AssessmentComponents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssessmentComponents()
    {
        return $this->hasMany(AssessmentComponents::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[CourseEnrollments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseEnrollments()
    {
        return $this->hasMany(CourseEnrollments::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[Schedules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSchedules()
    {
        return $this->hasMany(Schedules::class, ['course_id' => 'id']);
    }

    /**
     * Gets query for [[StudyProgram]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyProgram()
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }

}
