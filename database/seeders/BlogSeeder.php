<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'title' => '10 Best Practices for School Communication with Parents',
                'slug' => 'best-practices-school-communication-parents',
                'excerpt' => 'Effective communication is the foundation of a strong school community. Learn how to streamline your messaging strategy.',
                'content' => 'Effective communication is the foundation of a strong school community. Whether you\'re sharing important announcements, discussing student progress, or coordinating events, clear and timely messaging matters.

In this guide, we\'ll explore the best practices for communicating with parents using modern SMS and messaging platforms:

1. Be Clear and Concise: Keep messages short and to the point. Parents are busy and appreciate messages they can quickly understand.

2. Use a Consistent Schedule: Send updates at predictable times so parents know when to expect important information.

3. Personalize When Possible: Include the student\'s name and specific details to make communication more meaningful.

4. Provide Multiple Channels: Offer SMS, email, and app notifications so parents can choose their preferred method.

5. Keep Important Info Accessible: Maintain a centralized place where parents can access key information anytime.

6. Respect Privacy: Always handle sensitive information securely and responsibly.

7. Set Clear Expectations: Let parents know what types of messages they\'ll receive and how often.

8. Make Opt-Out Easy: Respect parents\' preferences and make it simple to adjust notification settings.

9. Use Positive Language: Frame messages positively, even when discussing challenges.

10. Follow Up with Details: Use SMS for urgent or time-sensitive alerts, then follow up with detailed information via email.',
                'author' => 'Ednify Team',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'How Digital Tools Transform Administrative Tasks',
                'slug' => 'digital-tools-transform-administrative-tasks',
                'excerpt' => 'Discover how modern technology is revolutionizing school administration and freeing up time for what matters most.',
                'content' => 'School administrators spend countless hours on routine tasks: sending messages, coordinating schedules, tracking attendance, and managing communications. But what if you could automate these tasks and focus on student success instead?

Digital tools are transforming how schools operate:

Automated Messaging: Platforms like Ednify SMS allow you to schedule messages, create templates, and automate routine announcements. This saves hours each week while ensuring consistent communication.

Student Tracking: Digital systems provide real-time insights into attendance, participation, and progress, helping you identify and support students who need extra help.

Parent Engagement: Two-way messaging platforms enable quick responses to parent questions and concerns, building stronger relationships between home and school.

Staff Coordination: Streamlined scheduling and communication tools help your team work more efficiently and stay aligned on priorities.

Data-Driven Decisions: Analytics and reporting tools give you insights into what\'s working and where improvements are needed.

The result? More time for strategic initiatives, improved student outcomes, and a happier, more engaged school community.',
                'author' => 'Ednify Team',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Success Story: How Victoria Memorial School Improved Parent Engagement',
                'slug' => 'victoria-memorial-school-parent-engagement-success',
                'excerpt' => 'Read how one school increased parent engagement by 45% using modern communication tools.',
                'content' => 'Victoria Memorial School faced a common challenge: low parent engagement and scattered communication channels. Teachers were sending messages through multiple platforms, parents were overwhelmed with information, and important updates often got lost.

The Challenge:
- Multiple communication channels causing confusion
- Low response rates from parents
- No way to track which parents received which messages
- Time-consuming manual message sending

The Solution:
Victoria Memorial implemented Ednify SMS to centralize all communication:

Unified Platform: All messages now go through one system, making it easy for parents to stay informed and for staff to manage communications.

Scheduled Messaging: Important reminders about events, deadlines, and urgent information are automatically sent at the right time.

Two-Way Communication: Parents can reply directly, allowing quick responses to questions and concerns.

Automated Updates: Attendance reminders, fee notifications, and event alerts are sent automatically, freeing up staff time.

The Results (After 3 months):
- Parent engagement increased by 45%
- Message open rates improved from 30% to 78%
- Staff time spent on communication reduced by 60%
- Parent satisfaction scores increased significantly

Today, Victoria Memorial School continues to improve communication and engagement with their growing parent community using Ednify SMS.',
                'author' => 'Ednify Team',
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'The Importance of Timely Notifications in Education',
                'slug' => 'importance-timely-notifications-education',
                'excerpt' => 'Understand why timing and relevance are crucial for effective educational messaging.',
                'content' => 'In education, timing is everything. Whether you\'re notifying parents about school closures, student achievements, or upcoming events, the right message at the right time makes all the difference.

Why Timing Matters:
Emergency Situations: Quick notifications about school closures due to weather, security concerns, or other emergencies ensure parent safety and peace of mind.

Event Reminders: Timely reminders about registration deadlines, field trips, or parent-teacher conferences boost attendance and engagement.

Academic Updates: Prompt notifications about grades, achievements, or areas needing improvement help parents stay engaged with their child\'s learning.

Behavioral Alerts: Quick notifications about positive behavior or concerns allow parents to reinforce learning at home.

Studies show that parents are more likely to respond to and act on notifications they receive at relevant moments. For example, a reminder about tomorrow\'s field trip sent the evening before has a much higher impact than the same message sent a week earlier.

Modern Communication Tools Make Timing Easier:
Scheduling: Send messages at optimal times for maximum engagement
Automation: Trigger messages based on specific events or milestones
Personalization: Tailor messages based on student grade level or class
Analytics: Track when parents are most likely to read and respond

By leveraging these tools, schools can ensure that important information reaches parents when they need it most.',
                'author' => 'Ednify Team',
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::firstOrCreate(
                ['slug' => $blog['slug']],
                $blog
            );
        }
    }
}
