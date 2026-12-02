<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $topics = [
            'تطوير تطبيقات الويب باستخدام Laravel',
            'أساسيات البرمجة بلغة PHP 8',
            'بناء واجهات المستخدم باستخدام Tailwind CSS و Vue.js',
            'تصميم وإدارة قواعد البيانات MySQL',
            'تطوير تطبيقات الموبايل باستخدام Flutter',
            'مقدمة في تحليل البيانات بلغة Python',
            'أساسيات الأمن السيبراني وحماية الشبكات',
            'تصميم تجربة وواجهات المستخدم UI/UX',
            'تطوير واجهات البرمجة RESTful APIs',
            'إدارة المشاريع البرمجية باستخدام Git و GitHub',
        ];

        return [
            'title' => fake()->randomElement($topics).' - '.fake()->numberBetween(1, 5),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 500, 5000),
            'duration' => fake()->randomElement([15, 20, 25, 30, 40, 45, 50, 60]),
        ];
    }
}
