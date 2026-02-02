<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseCMSSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = ['Thời sự', 'Thế giới', 'Kinh doanh', 'Khoa học', 'Sức khỏe', 'Thể thao', 'Giải trí', 'Du lịch'];
        foreach ($categories as $category) {
            Category::factory()->create([
                'name' => $category,
                'url' => Str::slug($category),
            ]);
        }

        $name = 'Nhà đầu tư cá voi gom Bitcoin trong lúc nhỏ lẻ tháo chạy';
        Article::factory()->create([
            'name' => $name,
            'url' => Str::slug($name),
            'hot_first' => 1,
            'user_id' => 1,
            'category_id' => 1,
            'content' => 'Nhà đầu tư "cá voi" đang là nhóm duy nhất mua vào Bitcoin trên thị trường, còn số nhỏ lẻ liên tục bán ra khi giá sụt mạnh. Dữ liệu on-chain cho thấy nhà đầu tư cá voi - nhóm nắm giữ từ 10.000 Bitcoin (BTC) trở lên - hiện là thành phần duy nhất trên thị trường đang mua vào tiền số lớn nhất thế giới khi giá lao dốc. Trong khi đó, tất cả nhóm nắm giữ còn lại đều đang bán ra. Dữ liệu on-chain tập hợp các thông tin từ chuyển tiền, kích hoạt hợp đồng thông minh, lịch sử giao dịch, số dư ví, dữ liệu staking... đều được ghi nhận công khai, vĩnh viễn và không thể chỉnh sửa. Sự phân hóa này được thể hiện rõ qua chỉ số Accumulation Trend Score theo nhóm ví của công ty phân tích Glassnode. Chỉ số này là thước đo hành vi tương đối của các thực thể có quy mô khác nhau dựa trên số dư và lượng BTC tích lũy trong 15 ngày gần nhất. Điểm số càng gần 1 cho thấy xu hướng mua vào, trong khi giá trị gần 0 phản ánh xu hướng bán ra.',
            'image_url' => 'bitcoin.png',
        ]);

        $name = 'Dấu hiệu tuổi tác bắt đầu đè nặng lên ông Trump';
        Article::factory()->create([
            'name' => $name,
            'url' => Str::slug($name),
            'hot_second' => 1,
            'user_id' => 1,
            'category_id' => 1,
            'content' => 'Thượng nghị sĩ Rand Paul cáo buộc ông Hegseth hoặc nói dối về vụ tập kích kép vào "xuồng ma túy" ngoài khơi Venezuela, hoặc không biết cấp dưới đang làm gì.',
            'image_url' => 'trump.png',
        ]);

        $name = 'Nam Phi tạm ngừng tham gia G20 giữa căng thẳng với Mỹ';
        Article::factory()->create([
            'name' => $name,
            'url' => Str::slug($name),
            'hot_second' => 1,
            'user_id' => 1,
            'category_id' => 1,
            'content' => 'Nam Phi cho biết nước này sẽ "tạm ngừng tham gia" các hoạt động thuộc khuôn khổ G20 trong thời gian Mỹ đảm nhận vai trò nước chủ tịch.',
            'image_url' => 'g20.png',
        ]);
    }
}
