# Quy tắc thiết kế Pet Adoption App

Tài liệu này ghi lại các quy tắc quan sát từ file [Pet Adoption App (Community)](https://www.figma.com/design/cpIwMB9o20vGzu3JPSL4z6/Pet-Adoption-App--Community-?node-id=4-0&t=w2XTHODH6LzvZmAb-1), page `main`, gồm màn hình chào mừng, trang khám phá và hồ sơ thú cưng. Số đo dưới đây dựa trên frame điện thoại khoảng 391 × 848 px; các giá trị không hiển thị trực tiếp trong bảng thuộc tính được mô tả định tính, không suy đoán mã màu.

## Hướng mỹ thuật

- Giao diện mobile-first, vui tươi và gần gũi; ảnh minh họa thú cưng là điểm nhấn chính.
- Dùng nền trắng cho các màn hình chức năng, kết hợp xanh dương tươi cho hành động và nền minh họa xanh da trời.
- Tạo độ mềm mại bằng góc bo lớn, thẻ màu pastel, bóng đổ nhẹ và các họa tiết dấu chân / hình tròn.
- Giữ mật độ nội dung thoáng; nhóm thông tin thành các vùng rõ ràng theo chiều dọc.

## Màu sắc

| Vai trò | Quy tắc quan sát |
| --- | --- |
| Nền màn hình | Trắng hoặc trắng ngà. Các màn hình chính dùng nền trắng sạch, không dùng nền màu phủ toàn bộ. |
| Màu thương hiệu / hành động | Xanh dương sáng, dùng cho nút chính, banner cộng đồng, lựa chọn danh mục đang hoạt động và một số icon liên kết. |
| Nền minh họa | Xanh da trời sáng; có các vòng tròn xanh nhạt trang trí và bóng mờ dưới mockup. |
| Nhấn phụ | Vàng ấm / cam nhạt, xanh lá non và xanh cyan nhạt. Ưu tiên dùng trên card, chip và nhãn dữ liệu để phân biệt nhóm. |
| Chữ chính | Xanh đen / navy đậm, tương phản cao trên nền sáng. Tiêu đề có thể dùng đậm hơn phần mô tả. |
| Chữ phụ | Xám trung tính hoặc xanh xám, dùng cho vị trí, khoảng cách, giới thiệu ngắn và nhãn. |
| Trạng thái yêu thích | Icon trái tim màu đỏ / hồng trên nút tròn nền trắng. |

Figma hiển thị các color style có tên `cover_bg`, `cover_circle`, `grey`, `text_1`, `text_2`, `text_3`, `yellow_gr`, `blue_gr`, `green_lght`, `yellow_lght`, `blue_lght`, `red_gr`, `pink`. Hãy tái sử dụng các style này nếu triển khai từ thư viện thiết kế. File không cung cấp hex trực tiếp trong vùng canvas đã đọc, nên bảng trên giữ theo vai trò và sắc thái quan sát.

## Bố cục và khoảng cách

- Khung điện thoại tham chiếu 391 × 848 px, bố cục một cột, cuộn dọc khi nội dung dài.
- Chừa lề nội dung đồng đều hai bên; tiêu đề, danh mục và danh sách thú cưng căn theo cùng một trục trái.
- Header trang khám phá đặt vị trí ở góc trái; thao tác tìm kiếm và thông báo nằm thành icon tròn bên phải.
- Các phần `Categories` và `Adopt Pet` có tiêu đề riêng, kèm liên kết `View all` nhỏ ở mép phải.
- Card thú cưng trong trang khám phá được xếp thành lưới hai cột, ảnh chiếm phần lớn card; card có nền pastel riêng để phân biệt.
- Thanh điều hướng đáy cố định trong khung, chứa các icon điều hướng đơn giản, phân bố đều.
- Hồ sơ thú cưng ưu tiên ảnh lớn ở nửa trên; thông tin tên, vị trí, thuộc tính, mô tả và CTA lần lượt xếp xuống dưới.

## Bo góc, bóng và bề mặt

- Màn hình điện thoại / panel trắng có bo góc lớn (mockup có bán kính khoảng 42 px theo thuộc tính frame được chọn); card nội dung cũng bo tròn mềm.
- Nút, chip, avatar icon và badge bo tròn dạng capsule hoặc hình tròn.
- Dùng bóng đổ khuếch tán nhẹ để tách panel khỏi nền; không dùng viền đậm làm khung chính.
- Card danh mục / thú cưng dùng nền màu phẳng pastel; giữ ảnh thú cưng không bị lấn bởi trang trí.

## Kiểu chữ và phân cấp

- Tiêu đề màn chào mừng lớn, đậm, căn giữa; nhấn từ khóa bằng xanh dương.
- Tên thú cưng và tiêu đề khu vực dùng cỡ vừa, đậm; nhãn vị trí / tuổi / giới tính nhỏ hơn.
- Nội dung mô tả ngắn dùng cỡ nhỏ và màu xám; giới hạn thành đoạn gọn, không cạnh tranh với ảnh.
- Nhãn button và chip dùng chữ ngắn, dễ quét; chữ trên CTA đủ tương phản với nền.

## Input, chip và điều khiển

Trong các màn hình Figma đọc được (welcome, khám phá, hồ sơ thú cưng) không có form nhập văn bản chuẩn. Có bộ chọn vị trí ở header, nút tìm kiếm/thông báo dạng icon, chip danh mục/bộ lọc và CTA. Các quy tắc text input dưới đây là cách áp dụng cùng ngôn ngữ thiết kế cho form mà backend yêu cầu, không phải pixel-spec của input có sẵn trong Figma.

- **Tìm kiếm / thông báo:** nút icon hình tròn hoặc gần tròn, nền trắng / sáng, bóng rất nhẹ; icon tối màu.
- **Danh mục:** chip bo tròn; trạng thái chọn có nền xanh dương và chữ trắng, trạng thái thường dùng nền xám rất nhạt / trắng và chữ đậm.
- **Bộ lọc:** icon trong ô vuông bo góc, nền sáng; đặt đầu hàng chip danh mục.
- **Yêu thích:** trái tim trong nút tròn trắng nổi trên card / ảnh; trạng thái nhấn dùng đỏ / hồng.
- **Text input cho form**: dùng nền trắng, góc bo lớn/capsule, viền mảnh xám sáng; label navy nhỏ phía trên, placeholder xám nhạt bên trong, icon tùy chọn ở đầu/cuối. Focus dùng viền xanh thương hiệu; lỗi dùng viền và thông báo đỏ/hồng; không chỉ dựa vào màu để biểu thị lỗi. Quy cách này được suy rộng từ thiết kế Figma vì frame không hiển thị text field.

## Button

- **CTA chính:** nền xanh dương sáng, dạng capsule bo tròn, chữ trắng; chiều ngang rộng và dễ chạm. Ví dụ: `Continue`, `Adopt Me`.
- **CTA phụ trong banner:** nút nhỏ màu vàng / cam, bo tròn, chữ sáng hoặc đậm tùy tương phản.
- **Liên kết phụ:** `View all` dùng chữ nhỏ màu vàng / cam, có thể kèm icon nhỏ; không tạo thành nút lớn.
- Duy trì khoảng đệm đủ quanh nhãn; CTA chính cần nổi bật hơn các icon và chip bằng màu đặc, kích thước và vị trí.

## Card và thông tin thú cưng

- Card danh sách: ảnh / hình minh họa phía trên, tên và thông tin ngắn ở dưới; màu nền pastel theo từng card (vàng nhạt, xanh lá nhạt).
- Card không cần viền tối; dùng bo góc và tương phản nền để phân tách.
- Hồ sơ: ảnh lớn trên nền vàng ấm có họa tiết tròn; tên và vị trí chồng nhẹ lên vùng chuyển tiếp ảnh / nội dung.
- Các thuộc tính như giới tính, tuổi, cân nặng trình bày thành các badge riêng, mỗi badge có màu pastel khác nhau và chữ nhỏ căn giữa.
- Giữ các thao tác gọi điện / nhắn tin / yêu thích dưới dạng icon button nhỏ, không cạnh tranh với nút `Adopt Me`.

## Màn hình chào mừng

- Minh họa người và thú cưng nằm ở nửa trên; vùng ảnh có nền vàng với họa tiết dấu chân / chấm tròn.
- Tiêu đề căn giữa phía dưới ảnh, chia hai dòng; cụm từ “Dream” được nhấn xanh.
- Mô tả ngắn đặt ngay sau tiêu đề, màu xám và căn giữa.
- Nút `Continue` xanh dương ở gần đáy; indicator trang nhỏ màu vàng nằm bên dưới.


## Quy tắc triển khai giao diện bằng Tailwind CSS

- Mọi style giao diện trong các file `.tsx` phải viết bằng Tailwind utility classes qua **NativeWind** và thuộc tính `className`, để dùng được trên iOS, Android và web. Tailwind CSS thuần không trực tiếp style component React Native; kiểm tra tài liệu Expo/NativeWind tương ứng với Expo SDK hiện tại trước khi cấu hình hoặc nâng phiên bản.
- Không dùng `StyleSheet.create` hoặc object `style` cho layout, màu, khoảng cách, typography, border, radius hay shadow thông thường. Chỉ dùng `style` cho giá trị runtime/animation không thể biểu diễn ổn định bằng utility class; phần style còn lại vẫn dùng `className`.
- Đặt token màu, radius và typography trong theme của NativeWind/Tailwind; dùng lại các token Figma (`blue_gr`, `yellow_lght`, `green_lght`, `text_1`...) thay vì tự đặt màu rải rác trong từng màn hình. Nếu giữ `src/theme/colors.ts`, file này chỉ lưu semantic token dùng trong logic và phải khớp với theme Tailwind.
- Dùng class tĩnh hoặc các nhánh class có thể nhận diện lúc build cho trạng thái thường/đang chọn/disabled/error. Không ghép tên class động từ giá trị runtime như `` `bg-${color}-500` ``; khai báo đầy đủ class cho từng trạng thái.
- Tạo component UI dùng chung (`Button`, `TextInput`, `Chip`, `Card`) và đóng gói các cụm class chuẩn trong component đó. Màn hình chỉ điều chỉnh class khi có khác biệt bố cục thực sự; không lặp lại style tùy tiện.
- Khai báo stylesheet toàn cục và cấu hình NativeWind/Tailwind theo phiên bản tương thích; import stylesheet ở root `app/_layout.tsx`. Không thêm CSS riêng cho từng trang để thay thế utility classes. Tham khảo [hướng dẫn Tailwind của Expo](https://docs.expo.dev/guides/tailwind/) và [tài liệu NativeWind](https://www.nativewind.dev/docs).

Ví dụ phong cách code mong muốn:

```tsx
import { Pressable, Text, View } from "react-native";

export function ExampleScreen() {
  return (
    <View className="flex-1 bg-white px-5 pt-6">
      <Text className="text-2xl font-bold text-ink">Khám phá thú cưng</Text>
      <Pressable className="mt-5 h-14 items-center justify-center rounded-full bg-primary">
        <Text className="font-semibold text-white">Bắt đầu</Text>
      </Pressable>
    </View>
  );
}
```
## Nguyên tắc áp dụng

1. Ưu tiên ảnh thú cưng và CTA chính trong thứ bậc thị giác.
2. Dùng xanh dương nhất quán cho hành động chính / trạng thái đang chọn.
3. Dùng pastel để phân nhóm và tạo cảm giác thân thiện, tránh dùng nhiều màu bão hòa cùng lúc.
4. Giữ thẻ và thao tác chạm lớn, bo tròn; tránh đường viền nặng và chữ phụ quá tương phản.
5. Ở màn hình nhỏ, bảo toàn khoảng thở và cấu trúc một cột; chỉ lưới card thú cưng dùng hai cột.

---

# Kế hoạch cấu trúc frontend theo API backend

Phần này đề xuất tổ chức app Expo theo Expo Router (theo quy ước dự án). Backend hiện cung cấp REST API cho xác thực, hồ sơ người dùng, thú cưng, nhận nuôi, bài viết, báo mất thú cưng, cửa hàng, sức khỏe, chat, thông báo và báo cáo vi phạm. Đăng ký và đăng nhập là route công khai; các thao tác ghi dữ liệu khác yêu cầu Sanctum. Trang đọc công khai nên vẫn dùng được khi chưa đăng nhập.

## Cây thư mục đề xuất

```text
frontend/
├── app/
│   ├── _layout.tsx
│   ├── index.tsx                         # Onboarding / entry
│   ├── (auth)/
│   │   ├── _layout.tsx
│   │   ├── login/index.tsx
│   │   └── register/index.tsx
│   ├── (tabs)/
│   │   ├── _layout.tsx                   # Bottom tabs
│   │   ├── explore/index.tsx
│   │   ├── community/index.tsx
│   │   ├── lost-pets/index.tsx
│   │   ├── stores/index.tsx
│   │   └── profile/index.tsx
│   ├── community/
│   │   ├── create/index.tsx
│   │   ├── edit/[id]/index.tsx
│   │   └── [id]/index.tsx
│   ├── adoptions/
│   │   ├── index.tsx
│   │   ├── create/index.tsx
│   │   ├── edit/[id]/index.tsx
│   │   ├── [id]/index.tsx
│   │   ├── [id]/request/index.tsx
│   │   └── [id]/requests/index.tsx
│   ├── lost-pets/
│   │   ├── create/index.tsx
│   │   ├── edit/[id]/index.tsx
│   │   └── [id]/index.tsx
│   ├── stores/
│   │   ├── create/index.tsx
│   │   ├── edit/[id]/index.tsx
│   │   └── [id]/
│   │       ├── index.tsx
│   │       └── services/
│   │           ├── index.tsx
│   │           ├── create/index.tsx
│   │           └── edit/[serviceId]/index.tsx
│   ├── pets/
│   │   ├── index.tsx                     # Pet của tài khoản
│   │   ├── create/index.tsx
│   │   ├── edit/[id]/index.tsx
│   │   └── [id]/index.tsx                # Chi tiết pet công khai
│   ├── profile/
│   │   ├── edit/index.tsx
│   │   └── [id]/index.tsx                # Hồ sơ công khai
│   ├── my-adoptions/index.tsx
│   ├── health/
│   │   ├── reminders/index.tsx
│   │   ├── reminders/create/index.tsx
│   │   ├── reminders/edit/[id]/index.tsx
│   │   └── pets/[petId]/records/
│   │       ├── index.tsx
│   │       ├── create/index.tsx
│   │       ├── edit/[recordId]/index.tsx
│   │       └── [recordId]/index.tsx
│   ├── reports/
│   │   ├── index.tsx
│   │   └── create/index.tsx
│   ├── notifications/index.tsx
│   ├── chat/
│   │   ├── index.tsx
│   │   └── [id]/index.tsx
│   └── settings/index.tsx
├── src/
│   ├── services/
│   │   ├── axios.ts                      # Axios instance + interceptors
│   │   ├── auth.service.ts
│   │   ├── user.service.ts
│   │   ├── pet.service.ts
│   │   ├── adoption.service.ts
│   │   ├── post.service.ts
│   │   ├── lostPet.service.ts
│   │   ├── store.service.ts
│   │   ├── health.service.ts
│   │   ├── chat.service.ts
│   │   ├── notification.service.ts
│   │   └── upload.service.ts
│   ├── components/
│   │   ├── ui/                           # Button, TextInput, Chip, Avatar, Card
│   │   ├── layout/                       # Screen, Header, SectionHeader
│   │   ├── pets/                         # PetCard, PetGallery, PetAttributeBadge
│   │   ├── adoptions/                    # AdoptionCard, AdoptionRequestForm
│   │   ├── community/                    # PostCard, CommentItem, PostComposer
│   │   ├── lostPets/                     # LostPetCard, StatusBadge
│   │   ├── stores/                       # StoreCard, ServiceRow, ReviewCard
│   │   └── feedback/                     # Loading, Error, EmptyState, Toast
│   ├── hooks/                            # useAuth, usePagination, feature hooks
│   ├── providers/                        # AuthProvider, QueryProvider (optional)
│   ├── theme/
│   │   ├── colors.ts                  # Semantic tokens matching Tailwind theme
│   │   ├── spacing.ts                 # Spacing conventions for utility classes
│   │   └── typography.ts              # Type scale used by shared components
│   ├── types/
│   │   ├── api.ts
│   │   └── models.ts                     # Types matching backend resources
│   └── utils/
│       ├── format.ts
│       └── validation.ts
├── assets/
│   ├── images/
│   └── icons/
├── global.css                       # Tailwind/NativeWind global stylesheet
├── tailwind.config.*                 # Theme/config compatible with the selected version
├── nativewind-env.d.ts
├── app.json
├── tsconfig.json
└── package.json
```

`app/` chứa Expo Router routes theo đúng mẫu folder-per-screen: tên folder là tên giao diện, `index.tsx` là trang mặc định, `create/index.tsx` tạo mới, `edit/[id]/index.tsx` chỉnh sửa, `[id]/index.tsx` xem chi tiết. Component, hook và service dùng chung đặt trong `src/`. Tất cả request backend đi qua Axios instance trong `src/services/axios.ts`; baseURL lấy từ `EXPO_PUBLIC_API_URL` và trỏ tới Laravel `/api`, còn `axios` được khai báo trong `package.json`. Các file `*.service.ts` gom endpoint theo domain và giữ kiểu dữ liệu rõ ràng. Cấu hình interceptor gắn bearer token Sanctum cho API protected, chuẩn hóa lỗi/401 và dùng multipart cho upload. API phân trang trả metadata nên danh sách tải thêm khi cuộn và giữ trạng thái loading/error/empty. Lưu token trong kho an toàn trên thiết bị; không ghi token vào log. Nhóm `(tabs)` phân biệt màn hình tab với flow sâu; Expo Router vẫn map các group này thành URL theo đường dẫn.

## Điều hướng chính

Tab bar cố định dưới cùng gồm **Khám phá**, **Cộng đồng**, **Thất lạc**, **Cửa hàng**, **Hồ sơ**. Chat và thông báo mở từ icon trên header để giữ tab bar gọn. Tin nhận nuôi, hồ sơ cá nhân, thú cưng của tôi và nhắc sức khỏe mở từ trang Hồ sơ hoặc từ CTA trong Khám phá. Màn hình onboarding chỉ là lối vào theo Figma; sau đăng nhập chuyển vào tab Khám phá.

## Đặc tả giao diện theo trang

### 1. Chào mừng và xác thực

- **Chào mừng (`/`)**: theo frame Figma: minh họa người và thú cưng ở nửa trên, tiêu đề căn giữa có từ khóa xanh, mô tả ngắn, CTA xanh `Bắt đầu`, chấm chỉ trang nhỏ màu vàng. CTA dẫn đến đăng nhập hoặc khám phá.
- **Đăng nhập (`/(auth)/login`)**: nền trắng, tiêu đề navy, trường email và mật khẩu dạng bo tròn, icon hiển thị mật khẩu, nút xanh `Đăng nhập`, liên kết sang đăng ký. Lỗi API hiển thị sát trường tương ứng.
- **Đăng ký (`/(auth)/register`)**: form cuộn gồm họ tên, email, điện thoại, mật khẩu, xác nhận mật khẩu; ngày sinh, giới tính, địa chỉ là tùy chọn. Chọn vai trò `Người nuôi` hoặc `Chủ cửa hàng` nếu cần. Dữ liệu theo `POST /auth/register`; danh sách vai trò lấy từ `GET /roles`.

### 2. Khám phá và thú cưng

- **Khám phá (`/(tabs)/explore`)**: header vị trí + tìm kiếm + thông báo như Figma; banner cộng đồng nền xanh, hàng chip lọc, mục thú cưng nhận nuôi dạng lưới hai cột trên card vàng nhạt / xanh lá nhạt. Backend chưa có endpoint danh sách thú cưng công khai độc lập, vì vậy phần khám phá thú cưng nên dùng danh sách tin `GET /adoptions` và nội dung từ các tin, không giả định có `GET /pets` công khai (endpoint này là thú cưng của người dùng đã đăng nhập).
- **Chi tiết thú cưng (`/pets/[id]`)**: gallery ảnh lớn, tên, loài/giống và thông tin do `GET /pets/{pet}` + `/images` trả về. Nếu đến từ tin nhận nuôi thì dùng CTA `Gửi yêu cầu nhận nuôi` dẫn sang chi tiết tin.
- **Danh sách nhận nuôi (`/adoptions`)**: danh sách card ảnh, tên/thông tin thú cưng, người đăng và trạng thái; bộ lọc dạng chip nếu API có tham số tương ứng. Dùng `GET /adoptions`, tải thêm theo phân trang.
- **Chi tiết tin nhận nuôi (`/adoptions/[id]`)**: ảnh, nội dung tin, thông tin chủ tin; CTA xanh cố định ở cuối vùng nội dung. Dùng `GET /adoptions/{id}`.
- **Gửi yêu cầu (`/adoptions/[id]/request`)**: form gồm lời nhắn (bắt buộc), số điện thoại liên hệ (bắt buộc), điều kiện nơi ở, kinh nghiệm và ảnh chỗ ở (tùy chọn); nút xanh gửi yêu cầu gọi `POST /adoptions/{id}/requests`.
- **Yêu cầu của tôi (`/my-adoptions`)**: danh sách tin liên quan, ngày gửi và badge trạng thái; lấy từ `GET /my-adoption-requests`. Người đăng tin xem danh sách người ứng tuyển trong `/adoptions/[id]/requests`, có thẻ ứng viên, lời nhắn và nút duyệt/từ chối trạng thái.

### 3. Cộng đồng

- **Bảng tin (`/(tabs)/community`)**: composer gọn “Bạn đang nghĩ gì?”, chip danh mục lấy `GET /post-categories`, danh sách `GET /posts`; mỗi card gồm avatar/tên, thời gian, nội dung, ảnh, lượt thích/bình luận. Nút tim dùng `POST /posts/{id}/like` khi đăng nhập.
- **Chi tiết bài viết (`/community/[id]`)**: bài viết đầy đủ phía trên, bình luận phân cấp phía dưới; tải `GET /posts/{id}` và `/comments`, tạo bình luận bằng `POST /posts/{id}/comments`. Ô nhập bình luận ghim cuối màn hình khi đã đăng nhập.
- **Tạo bài (`/community/create`)**: vùng nhập nội dung, chọn danh mục, thêm ảnh, chọn quyền xem; `POST /posts`. Dùng nút CTA xanh; các thao tác sửa/xóa chỉ hiện với bài của người dùng hiện tại.

### 4. Thú cưng thất lạc

- **Danh sách (`/(tabs)/lost-pets`)**: header tiêu đề, bộ lọc trạng thái/loài nếu API hỗ trợ, card có ảnh, trạng thái `Thất lạc/Đã tìm thấy`, địa điểm và ngày mất; gọi `GET /lost-pets`.
- **Chi tiết (`/lost-pets/[id]`)**: gallery, mô tả, vị trí lần cuối, ngày, tiền thưởng (nếu có), liên hệ; dùng `GET /lost-pets/{id}`. Nút báo cáo và gọi liên hệ dùng icon button.
- **Tạo tin (`/lost-pets/create`)**: tiêu đề, mô tả, loài, giống, địa chỉ lần cuối, ngày mất, điện thoại, tiền thưởng tùy chọn và ảnh; gọi `POST /lost-pets`. Form cuộn theo nhóm và có trường địa chỉ nổi bật.

### 5. Cửa hàng thú cưng

- **Danh sách (`/(tabs)/stores`)**: tìm kiếm / chip danh mục từ `GET /store-categories`, card cửa hàng có ảnh, tên, loại và địa chỉ; dữ liệu từ `GET /stores`.
- **Chi tiết (`/stores/[id]`)**: ảnh bìa, tên, sao đánh giá, địa chỉ, liên hệ/giờ mở cửa; các section dịch vụ và đánh giá lấy từ `/stores/{id}/services` và `/reviews`. Nút gọi/định vị dùng kiểu icon tròn và CTA đặt câu hỏi qua chat nếu có hội thoại.
- **Đánh giá**: form sao 1–5 và nội dung tùy chọn, gửi `POST /stores/{id}/reviews`; chỉ cho phép thao tác khi đăng nhập.
- **Quản lý cửa hàng**: trong Hồ sơ của chủ cửa hàng, danh sách `GET /my-stores`, form tạo/sửa thông tin, ảnh và dịch vụ dùng các API protected tương ứng. Không đặt trang quản trị cửa hàng trong tab công khai.

### 6. Hồ sơ, thú cưng của tôi và sức khỏe

- **Hồ sơ (`/(tabs)/profile`)**: avatar, tên, vai trò, số bài/thú cưng, các lối tắt tới thú cưng của tôi, bài viết, tin nhận nuôi, nhắc sức khỏe và cài đặt. Hồ sơ người khác dùng `GET /users/{id}` và các tab bài viết/thú cưng/người theo dõi.
- **Sửa hồ sơ (`/profile/edit`)**: họ tên bắt buộc; điện thoại, ngày sinh, giới tính, địa chỉ tùy chọn; avatar tải riêng. Gọi `PUT/PATCH /auth/profile`, avatar gọi `POST /auth/avatar`.
- **Thú cưng của tôi (`/pets`)**: lưới hai cột đồng nhất với PetCard; `GET /pets` yêu cầu đăng nhập. Nút thêm thú cưng mở form tên, loài, giống, giới tính, ngày sinh/tuổi, cân nặng/chiều cao, mô tả và ảnh; thao tác `POST /pets`, sửa/xóa và ảnh dùng các route `/pets/{id}`.
- **Sức khỏe (`/health/pets/[id]/records`)**: hồ sơ tiêm/chữa trị theo timeline, với loại, ngày, ghi chú và file đính kèm; dùng `/pets/{id}/health-records`. Tạo/sửa/xóa bằng các route health-records tương ứng.
- **Nhắc lịch (`/health/reminders`)**: danh sách theo ngày, badge sắp tới/hoàn tất, chọn thú cưng và loại nhắc; dùng `/health-reminders`, trạng thái cập nhật qua `PATCH /health-reminders/{id}/status`.

### 7. Chat và thông báo

- **Hộp thư (`/chat`)**: danh sách hội thoại, avatar người đối thoại, đoạn tin cuối, thời gian và badge chưa đọc; `GET /conversations`.
- **Hội thoại (`/chat/[id]`)**: bong bóng tin nhắn xanh dương cho tin của mình, nền xám sáng cho tin còn lại; composer ghim đáy, gửi `POST /conversations/{id}/messages`, tải lịch sử qua `/messages`, đánh dấu đã đọc bằng `/read`.
- **Thông báo (`/notifications`)**: danh sách theo thời gian, icon theo loại sự kiện, nền nhấn nhẹ cho mục chưa đọc; `GET /notifications`, `unread-count`, thao tác đọc từng mục / đọc tất cả qua các route tương ứng.

### 8. Trạng thái dùng chung và quyền truy cập

- Mỗi danh sách cần skeleton hoặc spinner khi tải, empty state thân thiện, nút thử lại khi lỗi mạng và tải thêm theo phân trang.
- Form hiển thị lỗi validation từ backend cạnh trường; khóa nút gửi khi đang gửi và báo thành công bằng toast.
- Khi thao tác cần đăng nhập mà người dùng chưa có phiên, mở màn đăng nhập rồi quay lại đúng trang trước đó.
- Các API `POST/PUT/PATCH/DELETE` đã liệt kê trong nhóm protected cần bearer token Sanctum; các API `GET` công khai vẫn cho phép xem nội dung mà không đăng nhập.
- Không dựng trang admin Laravel bên trong mobile app; phạm vi cây thư mục này là giao diện app người dùng và chủ cửa hàng.




## Chi tiết giao diện form create/edit

Form create và edit dùng cùng một component form theo từng domain; create để trống giá trị, edit tải dữ liệu hiện tại rồi điền sẵn. Trường bắt buộc có dấu `*`, label luôn nằm trên input, lỗi validation đặt sát trường; không dùng placeholder thay cho label.

| Thành phần | Thiết kế áp dụng |
| --- | --- |
| Text / số / điện thoại | Nền trắng, viền xám nhạt, bo góc 14–18 px, cao khoảng 50–54 px, padding ngang 16 px. Label navy đậm cỡ nhỏ; placeholder xám. Focus viền xanh dương. |
| Mật khẩu | Cùng kiểu input; icon mắt nằm trong vùng trailing, hit area tròn nền sáng. Lỗi đăng nhập hiển thị thành dòng ngắn màu đỏ/hồng bên dưới. |
| Nội dung dài | Text area nền trắng bo góc 16 px, cao theo nội dung; gợi ý số dòng / giới hạn nếu backend có giới hạn. |
| Chọn một giá trị | Dùng chip lựa chọn hoặc hàng selector nền xám sáng; lựa chọn hiện tại xanh dương, chữ trắng. Áp dụng cho loài, giới tính, trạng thái, vai trò, loại nhắc. |
| Ngày / giờ | Selector dạng hàng bo tròn, icon lịch nhỏ, hiển thị giá trị rõ; không giả lập bàn phím nhập ngày nếu có native picker. |
| Ảnh / avatar | Ô tải ảnh nền pastel, góc bo 18 px, icon ảnh và nhãn hướng dẫn; sau khi chọn hiển thị preview, nút xóa là icon tròn trắng có tim/đỏ theo ngữ cảnh. |
| Trạng thái lỗi | Viền đỏ/hồng, thông điệp chữ nhỏ ngay dưới input và icon cảnh báo nếu phù hợp; giữ nội dung user đã nhập. |
| Submit | CTA xanh dương dạng capsule, full-width gần cuối form; trạng thái gửi có spinner và khóa double-submit. CTA phụ `Hủy` dùng nền trắng/xám sáng, chữ navy. |

Màu xanh cho focus/CTA và pastel cho lựa chọn là suy rộng từ các style `blue_gr`, `blue_lght`, `yellow_lght`, `green_lght`, `red_gr`, `pink`; xác nhận token hex trong Figma trước khi đưa vào code. Form cần đủ khoảng cách giữa các trường, nhóm theo section và cuộn được trên chiều cao điện thoại.

### Các form theo API

- **Tạo/sửa tin nhận nuôi** (`/adoptions/create`, `/adoptions/edit/[id]`): ảnh chọn ở đầu; tiêu đề, loài, mô tả, điện thoại liên hệ là trường chính; giống, tuổi mô tả, giới tính, tình trạng sức khỏe, điều kiện nhận nuôi và liên kết pet là trường phụ. Dùng `POST /adoptions` hoặc `PUT/PATCH /adoptions/{id}`. Edit nạp dữ liệu hiện tại; nút đóng tin / đổi trạng thái đặt thành hành động phụ có xác nhận.
- **Tạo/sửa hồ sơ pet** (`/pets/create`, `/pets/edit/[id]`): ảnh đại diện/gallery, tên, loài, giống, giới tính, ngày sinh, cân nặng, chiều cao, màu lông, mô tả và trạng thái. Gọi `POST /pets` hoặc `PUT/PATCH /pets/{id}`.
- **Tạo/sửa bài cộng đồng** (`/community/create`, `/community/edit/[id]`): text area nội dung là trọng tâm; danh mục, ảnh và quyền xem ở các control riêng phía dưới. Gọi `POST /posts` hoặc `PUT/PATCH /posts/{id}`.
- **Tạo/sửa tin thất lạc** (`/lost-pets/create`, `/lost-pets/edit/[id]`): form theo nhóm “Thông tin thú cưng”, “Nơi và thời gian”, “Liên hệ”; ảnh, tiêu đề, mô tả, loài, địa chỉ lần cuối, ngày mất và điện thoại là chính; giống, tọa độ và tiền thưởng tùy chọn. Gọi `POST /lost-pets` hoặc `PUT/PATCH /lost-pets/{id}`.
- **Tạo/sửa cửa hàng** (`/stores/create`, `/stores/edit/[id]`): ảnh bìa, tên, danh mục, điện thoại, địa chỉ, tỉnh/huyện/xã là trường chính; email, website, tọa độ, giờ mở cửa và mô tả là tùy chọn. Dịch vụ quản lý trong section riêng (`/stores/[id]/services`), mỗi dịch vụ có tạo/sửa riêng với tên, mô tả, giá từ/đến và trạng thái. Gọi `/stores`, `/stores/{id}`, `/stores/{id}/services` và `/store-services/{service}` theo thao tác.
- **Tạo/sửa nhắc sức khỏe** (`/health/reminders/create`, `/health/reminders/edit/[id]`): chọn pet, tiêu đề, loại nhắc, ngày, lặp lại và ghi chú; ngày nhắc hiển thị nổi bật trong selector. Gọi `POST /health-reminders` hoặc `PUT/PATCH /health-reminders/{id}`.
- **Yêu cầu nhận nuôi** (`/adoptions/[id]/request`): lời nhắn và số điện thoại bắt buộc; điều kiện nơi ở, kinh nghiệm và ảnh nơi ở tùy chọn. Dùng một màn riêng, giải thích ngắn mục đích các thông tin trước nút gửi.
- **Đăng ký**: họ tên, email, mật khẩu và xác nhận mật khẩu; số điện thoại, ngày sinh, giới tính, địa chỉ tùy chọn; lựa chọn vai trò dạng chip. **Đăng nhập** chỉ email và mật khẩu; không nhồi các trường hồ sơ vào màn đăng nhập.

### Chi tiết trang còn lại

- **Hồ sơ người dùng** (`/profile/[id]`): avatar tròn lớn, tên/role, số liệu gọn; các tab bài viết, pet, follower/following. Nút theo dõi xanh khi chưa theo dõi, trạng thái đã theo dõi dùng nền sáng.
- **Thông báo** (`/notifications`): item card trắng, icon pastel theo loại, nội dung tối đa vài dòng, thời gian xám; unread có nền xanh rất nhạt hoặc chấm xanh, hành động đọc tất cả dạng link phụ.
- **Danh sách chat / hội thoại** (`/chat`, `/chat/[id]`): list item avatar + tên + tin nhắn cuối; unread badge xanh. Trong hội thoại, tin gửi là bubble xanh và chữ trắng, tin nhận nền xám nhạt và chữ navy; composer ghim dưới cùng, nút gửi tròn xanh.
- **Nhắc sức khỏe / hồ sơ sức khỏe**: timeline trắng với date divider, status chip pastel; CTA thêm record/reminder dùng xanh. Form tạo record nhóm loại, tiêu đề, ngày khám, ngày hẹn tiếp theo, phòng khám, mô tả và file đính kèm theo API.
- **Cài đặt** (`/settings`): danh sách tùy chọn dạng hàng bo nhẹ, icon pastel, tiêu đề navy, mô tả phụ xám; đăng xuất là action tách cuối trang và xác nhận trước khi thực hiện.
- **Báo cáo vi phạm** (`/reports/create`): form chọn loại nội dung/đối tượng, lý do dạng lựa chọn ngắn và mô tả bổ sung; nút gửi xanh. Lịch sử báo cáo cá nhân (`/reports`) là danh sách tối giản có trạng thái và ngày gửi; dùng `POST /reports` và `GET /reports/my`.


---















