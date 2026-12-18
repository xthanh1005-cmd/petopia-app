# Thiết kế Petopia

## 1. Định hướng

Petopia là cộng đồng dành cho người yêu thú cưng. Người dùng đến để đọc và chia sẻ bài viết, tìm hiểu các loài, giúp tìm thú cưng thất lạc, tìm mái ấm và theo dõi việc chăm sóc. Cửa hàng là những địa điểm và dịch vụ hỗ trợ cộng đồng. Mỗi trang cần thể hiện rõ một hoạt động và những người tham gia hoạt động đó.

Thiết kế lấy cảm hứng từ nhịp màu phong phú của bản xem trước. Mỗi màn hình có nhiều lớp màu phối hợp, một điểm nhìn chính và một hành động nổi bật. Sử dụng ảnh thú cưng thật, ảnh địa điểm và một số hình minh họa có sẵn ở những vị trí phù hợp. Minh họa nhỏ làm rõ ngữ cảnh hoặc tạo điểm nhấn cho trạng thái trống. Nội dung, hình ảnh và người dùng vẫn là trọng tâm.

Tài liệu mô tả 47 màn hình theo các tuyến trong bản xem trước. Ba trang giới thiệu là ba bước bên trong màn hình Chào mừng. Đăng nhập và Đăng ký là hai màn hình riêng. Các tên tuyến bên dưới tính từ thư mục `frontend/app`. Tài liệu là đặc tả thiết kế, chưa thay đổi giao diện ứng dụng.

## 2. Hệ màu và nền

Mỗi bảng màu có ba màu trở lên. Màu đầu tạo điểm nhận diện, màu thứ hai và thứ ba dùng cho mảng chuyển sắc hoặc chi tiết trang trí. Nền nhẹ được pha từ các màu này để giữ độ nhận diện khi cuộn. Màu chữ chính dùng `#17233D`, chữ phụ dùng `#526079`. Khi chữ đặt trên nền đậm, chọn trắng `#FFFFFF` và kiểm tra độ tương phản.

### Nền xuyên suốt

- Nền ứng dụng có sắc màu từ đầu trang tới cuối trang. Ví dụ nền Khám phá chuyển từ xanh nhạt sang tím sương và xanh bạc hà. Dùng các vùng màu lớn, mềm, chồng nhẹ ở mép trái và phải. Giữ vùng đọc ở giữa sáng và ít chi tiết.
- Header trải ngang bề rộng, nối với nền phía sau. Dùng hai hoặc ba màu chuyển tiếp, thêm mảng cong hoặc dải màu lệch ở mép. Có thể đặt một ảnh hoặc hình minh họa nhỏ ở góc phải khi phù hợp. Đặt tiêu đề và mô tả ở vùng chữ đủ tương phản.
- Mỗi trang chọn cách xử lý header riêng. Trang hồ sơ có ảnh bìa rộng và cao, trang bảng tin có khu vực soạn bài, trang cửa hàng có ảnh địa điểm gắn với con người và dịch vụ, trang biểu mẫu dùng đầu trang gọn.
- Thẻ nội dung dùng nền sáng có sắc riêng như `#F1ECFF`, `#E7F8F2` hoặc `#FFF1E5`. Chỉ dùng trắng ở vùng cần đọc rõ như nội dung bài viết, trường nhập và bảng chi tiết. Không phủ trắng toàn bộ phần cuộn.
- Tránh đặt nhiều họa tiết dưới văn bản nhỏ. Dải màu, hình khối và ảnh nền là lớp trang trí có thể tắt khi màn hình hẹp. Với ảnh nền, thêm lớp phủ tối ở vùng chữ.
- Màu cảnh báo `#B83A50` trên nền `#FFE8ED`, màu thành công `#08745A` trên nền `#DDF7EB`. Luôn kèm chữ trạng thái và icon để người dùng hiểu khi không phân biệt màu.

### Cách dùng bảng màu của từng trang

- Các mã trong mỗi mục được xếp theo thứ tự màu chính, màu phối, màu nhấn và nền. Bìa có bốn màu nhấn dành màu thứ tư cho một dải nhỏ hoặc chi tiết phụ.
- Bìa rộng dùng chuyển sắc từ trái trên sang phải dưới. Màu chính chiếm khoảng 45%, màu phối 35%, màu nhấn 20%. Đặt thêm một dải cong ở góc đối diện để màu nhấn xuất hiện ở cả hai phía. Giữ dải màu tránh vùng chữ.
- Nền cuộn bắt đầu bằng màu nền ghi ở từng trang. Ở phần đầu pha khoảng 12% màu chính, giữa pha 8% màu phối, cuối pha 6% màu nhấn. Có thể thêm hai mảng sáng lớn ở mép để nền có chiều sâu. Khu vực nội dung giữ sắc nền nhẹ liên tục.
- Với trang hồ sơ, bìa là điểm nhìn lớn nhất. Với bảng tin, bài viết và ảnh là điểm nhìn lớn nhất, header cao vừa đủ. Với biểu mẫu, dùng dải màu thấp và trường nhập nền sáng có sắc. Với cửa hàng, dùng ảnh không gian và các nhãn nhu cầu chăm sóc làm điểm nhìn.
- Dùng ảnh thật trong bìa khi có ảnh phù hợp. Minh họa đơn đã tải có thể nằm ở góc bìa hoặc trạng thái trống, kích thước khoảng 48–80. Nếu minh họa có nền không đồng nhất, đặt trong khung riêng và ưu tiên icon nét viền ở phần còn lại.

### Bố cục và tương tác

- Ưu tiên điện thoại. Lề ngang 16–20, khoảng cách giữa các mục 20–24, trong thẻ 12–16. Bo góc 16–24 cho thẻ, 24–32 cho bìa lớn. Vùng bấm tối thiểu 44 × 44.
- Tiêu đề trang 28–32, tiêu đề mục 18–22, nội dung 15–16, chú thích 12–14. Cho chữ xuống dòng theo cỡ chữ hệ thống. Nội dung dài mở rộng theo nội dung.
- Thanh điều hướng dưới giữ năm mục hiện có gồm Khám phá, Cộng đồng, Thất lạc, Cửa hàng và Hồ sơ. Tab chọn có icon đậm, nhãn rõ và vạch màu. Màn hình con dùng nút quay lại và giữ vị trí cuộn khi trở về.
- Nút chính dùng chuyển sắc của trang, nút phụ dùng viền hoặc nền nhuộm nhẹ. Một màn hình chỉ có một hành động chính tại một thời điểm. Khi bàn phím mở, cuộn để thấy trường đang nhập và nút gửi.
- Trạng thái tải dùng khung xương cùng bố cục. Trạng thái rỗng có icon hoặc minh họa nhỏ, lời giải thích và hành động phù hợp. Lỗi có nút thử lại. Không hiển thị số lượng, vị trí hoặc đánh giá chưa có dữ liệu.

## 3. Icon và hình ảnh

Thư viện đã cài là `@expo/vector-icons`. Dùng `import { Ionicons } from '@expo/vector-icons'` và tên trong từng mục bên dưới. Các tên có hậu tố `-outline` dành cho trạng thái thường. Khi chọn có thể dùng tên tương ứng không có hậu tố nếu thư viện hỗ trợ. Dùng cùng một kiểu nét trong một nhóm. Icon thường 20–24, trong nút 18–20, icon tiêu đề 24. Không dùng dấu chân làm biểu tượng mặc định.

Ảnh thật hiện có nằm tại `frontend/assets/images/pet` và `frontend/assets/images/shop`. Dùng ảnh đúng loài hoặc địa điểm. Với ảnh người dùng và ảnh bài viết, ưu tiên đường dẫn dữ liệu thực tế và ảnh thay thế khi thiếu. Ảnh bìa hồ sơ có thể dùng ảnh người dùng đã chọn hoặc bìa mặc định nhiều màu.

Thư mục `frontend/assets/icons` chứa các ảnh đã tải. Một số ảnh là minh họa, chẳng hạn `meu.png` là mèo ló lên trên một dải xanh. Có thể dùng ảnh này nhỏ ở trạng thái hồ sơ thú cưng trống hoặc cạnh bìa chăm sóc. Các tệp như `cac_icon_thu.png` và `icon_cac_trang.png` chứa nhiều hình, không dùng nguyên tấm làm icon. Chỉ dùng ảnh đơn đã kiểm tra nội dung, nền và quyền sử dụng. Nếu ảnh có nền trắng hoặc khung viền, dùng trong vùng minh họa riêng hoặc dùng Ionicons thay thế. Không lặp minh họa trên mọi thẻ.

## 4. Đặc tả từng màn hình

### 01. Chào mừng

Tuyến `/`. Gồm **3 trang giới thiệu** trong cùng màn hình. Mỗi trang có một bố cục bìa lớn, tiêu đề, mô tả, chỉ báo 1/3–3/3 và nút chuyển bước.

- Trang 1 dùng `#FF8A35`, `#F34D79`, `#FFD66B` trên nền `#FFF0E2`. Đặt ảnh thú cưng thật lớn ở nửa trên, mảng cam và hồng chạy quanh mép ảnh. Bên dưới là “Tìm người bạn mơ ước”, mô tả nhận nuôi và nút Tiếp tục. Dùng `heart-outline` và `arrow-forward`.
- Trang 2 dùng `#3859E0`, `#13B8C4`, `#A77DF2` trên nền `#EAF2FF`. Bìa gồm ảnh thú cưng cùng lớp thẻ bài viết nghiêng nhẹ, hiển thị avatar và bình luận mẫu. Tiêu đề “Kết nối cộng đồng yêu thú cưng”. Dùng `chatbubbles-outline` và `people-outline`.
- Trang 3 dùng `#008D83`, `#68C794`, `#FFC65D` trên nền `#E2F7EE`. Bìa là ảnh thú cưng bên cạnh một thẻ lịch chăm sóc. Tiêu đề “Chăm sóc toàn diện mỗi ngày”. Dùng `medkit-outline`, `calendar-outline` và `checkmark-circle-outline`.
- Cho phép vuốt hoặc chọn chỉ báo trang. Trang cuối có nút Đăng nhập khi chưa xác thực và Vào trang Khám phá khi đã xác thực. Giữ lối tắt Đăng nhập ở các trang trước.

### 02. Đăng nhập

Tuyến `/(auth)/login`. Bảng màu `#344FD1`, `#26AFC5`, `#A483E8`, nền `#EAF0FF`.

- Header thấp với logo Petopia, nút quay lại và ảnh thú cưng nhỏ ở góc. Dải màu xanh, tím chuyển sang xanh ngọc ở mép phải.
- Bên dưới đặt tiêu đề Đăng nhập, mô tả ngắn và thẻ biểu mẫu có email hoặc số điện thoại, mật khẩu. Dùng `mail-outline`, `lock-closed-outline`, `eye-outline` và `eye-off-outline` cho trường tương ứng.
- Nút đăng nhập chiếm chiều ngang. Dòng cuối dẫn tới Đăng ký. Thông báo lỗi nằm ngay dưới trường liên quan hoặc đầu biểu mẫu nếu lỗi kết nối.

### 03. Đăng ký

Tuyến `/(auth)/register`. Bảng màu `#E64678`, `#FF9855`, `#FFD16D`, nền `#FFF0E9`.

- Header gọn có tên Petopia và ảnh thú cưng nhỏ. Dải hồng, cam và vàng nối vào nền biểu mẫu cuộn.
- Đặt lựa chọn vai trò Chủ nuôi và Chủ cửa hàng ở đầu với `person-outline`, `storefront-outline`. Sau đó là họ tên, email, điện thoại, mật khẩu, xác nhận mật khẩu, ngày sinh, giới tính và địa chỉ theo dữ liệu hiện có.
- Dùng `person-outline`, `mail-outline`, `call-outline`, `lock-closed-outline`, `calendar-outline`, `location-outline`. Nút Tạo tài khoản ở cuối, có liên kết Đăng nhập và thông báo lỗi cạnh trường.

### 04. Khám phá

Tuyến `/(tabs)/explore`. Bảng màu `#245BDF`, `#00A7B5`, `#8064D9`, nền `#E9F1FF` chuyển sang `#E6F7F0`.

- Header có tiêu đề Khám phá, mô tả và ảnh thú cưng đặt lệch phải. Phối xanh lam, xanh ngọc và tím ở các mép. Nút `chatbubbles-outline`, `notifications-outline` nằm cạnh tiêu đề nếu đủ chỗ.
- Tiếp theo là ô tìm loài hoặc giống, bộ lọc dạng chip và mục Khám phá theo loài. Bố trí ảnh chó, mèo, chim và thỏ thành hai cột, nhóm thú nhỏ và cá chiếm cả hàng. Mỗi thẻ có lớp phủ tối ở chân ảnh để đọc chữ.
- Thư viện thú cưng hiển thị ảnh ngang cuộn được. Chủ đề Nhận nuôi, Thất lạc, Chăm sóc dùng `heart-outline`, `location-outline`, `medkit-outline` với các nền hồng, cam và xanh. Giữ hành trình từ khám phá tới hồ sơ hoặc hoạt động tương ứng.

### 05. Bảng tin cộng đồng

Tuyến `/(tabs)/community`. Bảng màu `#7046D7`, `#C45CB3`, `#F18B73`, nền `#F1E9FF` pha hồng sương.

- Header là dải tím chuyển hồng với tiêu đề Cộng đồng và ảnh nhỏ của các bài gần đây khi có dữ liệu. Nút thông báo và hộp thư đặt bên phải với `notifications-outline`, `chatbubbles-outline`.
- Đặt thanh soạn bài ngay sau header, có avatar, lời mời chia sẻ và `create-outline`. Bên dưới là lựa chọn Mới nhất, Đang theo dõi, danh mục và nút tìm kiếm `search-outline`.
- Bài viết là thẻ có avatar, tên, thời gian, nội dung, ảnh theo tỉ lệ gốc và hàng thích, bình luận. Dùng `heart-outline`, `chatbubble-outline`, `ellipsis-horizontal`. Nền thẻ sáng để tập trung vào bài viết.

### 06. Chi tiết bài viết

Tuyến `/community/[id]`. Bảng màu `#6349D1`, `#A66BDD`, `#F18DA9`, nền `#F1EAFE`.

- Header thấp chứa nút quay lại và nhãn Bài viết. Dải màu mảnh dẫn vào avatar, tên và thời gian của tác giả.
- Hiển thị nội dung và ảnh ở chiều rộng khả dụng. Hàng thích và bình luận nằm dưới ảnh. Dùng `heart-outline`, `chatbubble-outline`, `ellipsis-horizontal` cho menu theo quyền.
- Phần bình luận xếp theo hàng avatar và nội dung. Ô nhập nằm cuối hoặc bám đáy khi đang trả lời, có `send-outline` và tránh che bàn phím.

### 07. Tạo bài viết

Tuyến `/community/create`. Bảng màu `#7046D7`, `#D768B4`, `#FF9B70`, nền `#F3EAFE`.

- Header có nút đóng hoặc quay lại, tiêu đề Viết bài và nút Đăng. Dải chuyển sắc mảnh phía trên tạo liên kết với bảng tin.
- Avatar và tên người viết ở đầu vùng nhập. Ô nội dung rộng, chọn danh mục bên dưới, tiếp theo là vùng chọn ảnh và xem trước.
- Dùng `image-outline`, `albums-outline`, `close-circle-outline`, `pricetag-outline`. Khi chưa có nội dung hợp lệ, nút Đăng ở trạng thái chờ và có hướng dẫn.

### 08. Sửa bài viết

Tuyến `/community/edit/[id]`. Bảng màu `#584AC8`, `#AD72DA`, `#F2A2BB`, nền `#EEE9FF`.

- Header gọn với Quay lại và Lưu thay đổi. Nội dung đã có điền sẵn trong ô nhập lớn.
- Hiển thị ảnh hiện tại dưới dạng dải ảnh có nút gỡ từng ảnh. Cho chọn ảnh mới và đổi danh mục bên dưới.
- Dùng `create-outline`, `image-outline`, `close-circle-outline`, `checkmark-outline`. Nếu rời trang khi có thay đổi, hỏi trước khi bỏ bản sửa.

### 09. Danh sách thú cưng thất lạc

Tuyến `/(tabs)/lost-pets`. Bảng màu `#D96A28`, `#F5A72D`, `#E95870`, nền `#FFF1DA`.

- Header có tiêu đề Thất lạc và lời mời cộng đồng hỗ trợ. Dùng ảnh thú cưng thật hoặc minh họa nhỏ về tìm kiếm ở mép phải.
- Đặt bộ lọc khu vực, loài và trạng thái dưới header. Nút Đăng tin nằm cạnh tiêu đề mục kết quả hoặc ở đáy khi cuộn.
- Mỗi tin có ảnh lớn bên trái hoặc trên đầu, tên thú cưng, khu vực và thời điểm nổi bật. Dùng `location-outline`, `time-outline`, `add-circle-outline`, `search-outline`. Màu cam cho tin đang tìm, xanh cho đã tìm thấy.

### 10. Chi tiết tin thất lạc

Tuyến `/lost-pets/[id]`. Bảng màu `#D66927`, `#F6B632`, `#E75C70`, nền `#FFF0DB`.

- Ảnh thú cưng tràn chiều rộng đầu trang, có nút quay lại trên lớp phủ tối. Tên, nhãn trạng thái và thời gian đặt ngay dưới ảnh.
- Khối địa điểm cuối cùng có `location-outline`, tiếp theo là mô tả nhận dạng và thông tin liên hệ được phép hiển thị.
- Nút nhắn người đăng dùng `chatbubble-outline`. Menu sửa hoặc báo cáo xuất hiện theo quyền. Nếu đã tìm thấy, đổi nhãn sang xanh `#08745A` và giữ trạng thái rõ ràng.

### 11. Tạo tin thất lạc

Tuyến `/lost-pets/create`. Bảng màu `#D66B27`, `#F4B13C`, `#E75B75`, nền `#FFF1DF`.

- Header ghi Đăng tin thất lạc, có dải màu cam vàng và biểu tượng `search-outline`. Vùng ảnh ở đầu giúp cộng đồng nhận dạng thú cưng.
- Nhóm trường đầu gồm tên, loài, đặc điểm. Nhóm tiếp theo gồm địa điểm và thời điểm thất lạc, sau đó là mô tả và cách liên hệ theo biểu mẫu hiện có.
- Dùng `image-outline`, `location-outline`, `calendar-outline`, `document-text-outline`. Nút Đăng tin ở cuối, lỗi hiển thị cạnh trường.

### 12. Sửa tin thất lạc

Tuyến `/lost-pets/edit/[id]`. Bảng màu `#C95D25`, `#F0A936`, `#EA7884`, nền `#FFF0E0`.

- Header có Quay lại và Lưu thay đổi. Ảnh hiện tại hiển thị thành dải nhỏ để dành chỗ cho thông tin cần sửa.
- Điền sẵn tên, đặc điểm, địa điểm, thời gian và mô tả. Nếu có thao tác cập nhật trạng thái, đặt trong khối riêng với xác nhận rõ.
- Dùng `create-outline`, `location-outline`, `image-outline`, `checkmark-circle-outline`. Giữ lỗi và dữ liệu nhập khi lưu thất bại.

### 13. Cửa hàng và dịch vụ

Tuyến `/(tabs)/stores`. Bảng màu `#087F83`, `#35BC9C`, `#F5B65A`, nền `#E2F5ED` pha xanh lam nhạt.

- Header “Địa điểm chăm sóc” có ảnh không gian thú cưng hoặc ảnh cửa hàng thực tế, dải xanh ngọc và vàng ấm. Mô tả “Những nơi cộng đồng có thể tìm dịch vụ chăm sóc”.
- Dưới header là các lối chọn nhu cầu Spa, Phòng khám, Cửa hàng theo danh mục dữ liệu có sẵn. Dùng `cut-outline`, `medkit-outline`, `storefront-outline` với màu nền riêng. Tìm kiếm thu gọn thành nút `search-outline`, mở ô nhập khi chạm.
- Danh sách địa điểm hiển thị ảnh không gian, tên, địa chỉ, đánh giá và số nhận xét nếu có. Ưu tiên nhận xét cộng đồng và thông tin liên hệ. Không thêm giá bán, giỏ hàng hay nút mua. Thao tác quản lý cửa hàng chỉ hiện với tài khoản có quyền.
- Chọn sắp xếp và lọc từ nút `options-outline`. Không vẽ bản đồ hoặc nhãn “gần bạn” khi chưa có dữ liệu vị trí.

### 14. Chi tiết cửa hàng

Tuyến `/stores/[id]`. Bảng màu `#087C80`, `#35BFA1`, `#F3B657`, nền `#E2F6EF`.

- Bìa ảnh cửa hàng chiếm khoảng một phần ba chiều cao đầu màn hình. Nút quay lại đặt trên ảnh, lớp phủ tối giúp nhìn rõ.
- Tên, địa chỉ, giờ hoạt động và đánh giá nằm trong khối thông tin ngay dưới bìa. Dùng `location-outline`, `time-outline`, `star-outline`, `call-outline` cho dữ liệu thực có.
- Các mục Giới thiệu, Dịch vụ và Nhận xét cộng đồng nối tiếp theo chiều dọc. Nút liên hệ và xem dịch vụ ưu tiên cho khách. Chủ cửa hàng có thêm `create-outline` và lối quản lý dịch vụ.

### 15. Tạo cửa hàng

Tuyến `/stores/create`. Bảng màu `#087C80`, `#3CBF9A`, `#F4BA63`, nền `#E5F6EF`.

- Header ghi Thêm địa điểm chăm sóc, có dải chuyển sắc thấp. Vùng ảnh bìa và ảnh địa điểm nằm đầu biểu mẫu.
- Nhóm thông tin cơ bản gồm tên, danh mục, địa chỉ, liên hệ và phần giới thiệu theo trường hiện có. Dùng `storefront-outline`, `location-outline`, `call-outline`, `image-outline`.
- Chia biểu mẫu thành các khối có nhãn. Nút Lưu cửa hàng ở cuối và báo lỗi cạnh trường tương ứng.

### 16. Sửa cửa hàng

Tuyến `/stores/edit/[id]`. Bảng màu `#087884`, `#31B89C`, `#E9B261`, nền `#E4F5EF`.

- Header có tên cửa hàng nhỏ, nút quay lại và Lưu. Bìa ảnh hiện tại có nút thay ảnh.
- Bên dưới là thông tin đã điền, chia thành Địa điểm, Liên hệ và Giới thiệu. Dùng `create-outline`, `image-outline`, `location-outline`, `call-outline`.
- Có lối sang quản lý dịch vụ với `construct-outline`. Chỉ cho tài khoản có quyền thực hiện thay đổi.

### 17. Dịch vụ cửa hàng

Tuyến `/stores/[id]/services`. Bảng màu `#087F83`, `#45BE9D`, `#F5BD62`, nền `#E3F7F0`.

- Header có tên địa điểm và tiêu đề Dịch vụ chăm sóc. Dải ảnh cửa hàng nhỏ tạo ngữ cảnh.
- Mỗi dịch vụ có icon, tên, mô tả và thông tin thời lượng hoặc phí nếu dữ liệu có. Dùng `cut-outline`, `medkit-outline`, `calendar-outline` theo loại dịch vụ.
- Khách đọc danh sách theo nhóm. Chủ cửa hàng thấy nút `add-circle-outline` và menu `create-outline` cho từng mục.

### 18. Tạo dịch vụ

Tuyến `/stores/[id]/services/create`. Bảng màu `#008684`, `#46BD9D`, `#F1B459`, nền `#E4F6EF`.

- Header gọn ghi Thêm dịch vụ và tên cửa hàng. Dùng `construct-outline` ở nhãn nhóm.
- Trường tên, mô tả và các thông tin dịch vụ hiện có nằm theo thứ tự từ tổng quan đến chi tiết. Nhãn luôn hiển thị phía trên ô nhập.
- Dùng `document-text-outline`, `time-outline`, `checkmark-outline`. Nút Lưu dịch vụ ở cuối và giữ dữ liệu khi có lỗi.

### 19. Sửa dịch vụ

Tuyến `/stores/[id]/services/edit/[serviceId]`. Bảng màu `#087884`, `#37B8A1`, `#EAB664`, nền `#E5F6EF`.

- Header có nút quay lại, tên dịch vụ và Lưu thay đổi. Hiển thị dữ liệu hiện tại trong biểu mẫu.
- Nhóm thông tin cơ bản trước phần mô tả và các trường tùy chọn hiện có. Dùng `create-outline`, `document-text-outline`, `checkmark-outline`.
- Nếu hỗ trợ xóa, đặt trong menu quản lý riêng và hỏi xác nhận. Khi lưu thành công, quay về danh sách dịch vụ.

### 20. Hồ sơ của tôi

Tuyến `/(tabs)/profile`. Bảng màu `#4057C8`, `#A16CE0`, `#F49A71`, `#40BDA9`, nền `#EDE9FF`.

- Bìa chiếm toàn chiều ngang, cao khoảng 170–210 trên điện thoại. Dùng ảnh bìa người dùng nếu có. Bìa mặc định là chuyển sắc xanh lam, tím, hồng đào và xanh ngọc ở các dải cong lớn. Có thể đặt một ảnh thú cưng nhỏ ở góc khi có ảnh phù hợp.
- Avatar tròn 76–88 chồng lên mép dưới bìa, tên và giới thiệu nằm bên dưới. Nút chỉnh sửa đặt bên phải với `create-outline`, có nền sáng đủ tương phản.
- Nền cuộn tiếp tục pha tím sương và xanh ngọc rất nhẹ. Nhóm Thú cưng của tôi, Lịch chăm sóc, Yêu cầu nhận nuôi, Tin nhắn và Cửa hàng của tôi thành các hàng hoặc lưới hai cột có sắc riêng. Dùng `heart-outline`, `calendar-outline`, `chatbubbles-outline`, `storefront-outline`, `settings-outline`.
- Nếu chưa đăng nhập, giữ bìa màu, thay thông tin cá nhân bằng lời mời đăng nhập và đăng ký. Không hiển thị dữ liệu riêng khi chưa xác thực.

### 21. Hồ sơ người dùng

Tuyến `/profile/[id]`. Bảng màu `#435AC8`, `#8C70D9`, `#F29787`, nền `#EEE9FF`.

- Bìa rộng có ảnh công khai nếu có, mặc định phối xanh chàm, tím và hồng đào. Avatar chồng mép bìa, nút quay lại nằm trên lớp phủ.
- Hiển thị tên, phần giới thiệu và thông tin công khai. Nút Nhắn tin dùng `chatbubble-outline` khi có quyền. Phần bài viết hoặc thú cưng công khai xếp bên dưới nếu dữ liệu hỗ trợ.
- Dùng `person-outline`, `images-outline`, `chatbubble-outline` cho các nhóm. Menu báo cáo ở góc, dùng `ellipsis-horizontal`.

### 22. Sửa hồ sơ

Tuyến `/profile/edit`. Bảng màu `#4057C8`, `#9267D8`, `#EE9B85`, nền `#EEE9FF`.

- Header gọn có Quay lại và Lưu. Đầu trang là bìa nhiều màu và avatar hiện tại, có nút thay ảnh ở vùng tương ứng khi ứng dụng hỗ trợ.
- Bên dưới là các nhóm thông tin cá nhân, liên hệ và giới thiệu theo trường hiện có. Điền sẵn dữ liệu, chia nhóm bằng khoảng cách và tiêu đề nhỏ.
- Dùng `person-outline`, `image-outline`, `call-outline`, `calendar-outline`, `document-text-outline`. Hiển thị lỗi cạnh trường và giữ nội dung khi lưu thất bại.

### 23. Thú cưng của tôi

Tuyến `/pets`. Bảng màu `#B96223`, `#F3A844`, `#E96E84`, nền `#FFF0D8`.

- Header “Thú cưng của tôi” có ảnh thú cưng nổi bật từ hồ sơ nếu có. Khi trống có thể dùng minh họa nhỏ `meu.png` trong vùng riêng, đi cùng lời mời thêm hồ sơ.
- Danh sách là thẻ hồ sơ ảnh lớn, tên, loài, giống và thông tin cơ bản. Mỗi thẻ có lối vào hồ sơ và sức khỏe, với `document-text-outline`, `heart-outline`.
- Nút `add-circle-outline` Thêm thú cưng đặt ở header hoặc cuối danh sách. Không trình bày thẻ như sản phẩm bán.

### 24. Khám phá hồ sơ thú cưng

Tuyến `/pets/explore`. Bảng màu `#305BCE`, `#17A9B1`, `#A574DA`, nền `#E7F2FF`.

- Header có ảnh thú cưng và tiêu đề Khám phá hồ sơ. Ô tìm kiếm và chip loài nằm ngay bên dưới.
- Hiển thị ảnh, tên và thông tin công khai của từng thú cưng. Dùng hai cột ảnh khi đủ rộng, một cột khi chữ dài hoặc màn hẹp.
- Dùng `search-outline`, `filter-outline`, `person-outline` và `chevron-forward`. Khi không có kết quả, hiển thị gợi ý đổi bộ lọc trên nền nhuộm nhẹ.

### 25. Chi tiết thú cưng

Tuyến `/pets/[id]`. Bảng màu `#D37929`, `#F4B34D`, `#EF7B92`, nền `#FFF1DE`.

- Ảnh bìa thú cưng rộng, vuốt xem thư viện khi có nhiều ảnh. Nút quay lại và menu đặt trên ảnh với nền tương phản.
- Tên, loài, giống và ngày sinh nằm dưới ảnh. Phần giới thiệu, ảnh khác và sức khỏe theo thứ tự. Hồ sơ riêng có nút sửa và xem sổ sức khỏe.
- Dùng `images-outline`, `calendar-outline`, `create-outline`, `medkit-outline`. Ẩn thông tin sức khỏe riêng tư với người không có quyền.

### 26. Thêm thú cưng

Tuyến `/pets/create`. Bảng màu `#C36C25`, `#F5AB47`, `#ED7A91`, nền `#FFF1DD`.

- Header gọn ghi Thêm thú cưng. Vùng chọn ảnh nằm đầu, có khung xem trước và lời hướng dẫn.
- Nhóm tên, loài, giống, ngày sinh và thông tin bổ sung theo dữ liệu hiện có. Lựa chọn loài dùng chip chữ có thể cuộn.
- Dùng `image-outline`, `list-outline`, `calendar-outline`, `checkmark-outline`. Nút Tạo hồ sơ ở cuối.

### 27. Sửa thú cưng

Tuyến `/pets/edit/[id]`. Bảng màu `#BC6426`, `#F0A448`, `#EA8290`, nền `#FFF0DE`.

- Header có tên thú cưng, quay lại và Lưu. Ảnh hiện tại hiển thị kèm nút thay ảnh.
- Điền sẵn các trường của hồ sơ, nhóm thông tin nhận dạng trước phần ghi chú. Dùng `create-outline`, `images-outline`, `calendar-outline`, `checkmark-outline`.
- Nếu có thao tác xóa hồ sơ, đặt trong menu quản lý với xác nhận và giải thích ảnh hưởng đến dữ liệu liên quan.

### 28. Danh sách nhận nuôi

Tuyến `/adoptions`. Bảng màu `#D53D73`, `#F78361`, `#F8BD56`, nền `#FFE9F1`.

- Header “Tìm mái ấm” dùng ảnh thú cưng và dải hồng, cam, vàng. Mô tả ngắn về kết nối người nhận nuôi.
- Bộ lọc loài và khu vực nằm dưới header. Thẻ ảnh hiển thị tên, loài, khu vực, trạng thái và lời giới thiệu ngắn.
- Dùng `heart-outline`, `location-outline`, `filter-outline`, `add-circle-outline`. Nút Đăng tin dành cho người có quyền. Không gắn giá hoặc nhãn mua.

### 29. Chi tiết tin nhận nuôi

Tuyến `/adoptions/[id]`. Bảng màu `#D53F76`, `#F48662`, `#F5BC59`, nền `#FFEAF1`.

- Bìa ảnh thú cưng toàn chiều rộng, hỗ trợ thư viện ảnh. Tên, loài, địa điểm và trạng thái nhận nuôi ngay dưới ảnh.
- Phần mô tả và điều kiện chăm sóc nằm trước thông tin người đăng. Có lối xem hồ sơ hoặc nhắn tin nếu được phép.
- Dùng `heart-outline`, `location-outline`, `person-outline`, `chatbubble-outline`. Nút Gửi yêu cầu nhận nuôi nổi bật. Chủ tin thấy lối xem yêu cầu và sửa tin.

### 30. Gửi yêu cầu nhận nuôi

Tuyến `/adoptions/[id]/request`. Bảng màu `#D63F77`, `#F18863`, `#F7B95E`, nền `#FFEAF2`.

- Header thấp có ảnh nhỏ và tên thú cưng đang xin nhận nuôi. Dải màu mềm dẫn vào biểu mẫu.
- Hiển thị các trường lý do, thông tin liên hệ và điều kiện chăm sóc theo biểu mẫu hiện có. Dùng `document-text-outline`, `call-outline`, `home-outline`.
- Nút Gửi yêu cầu ở cuối. Hiển thị lỗi và trạng thái đang gửi. Sau thành công dẫn tới Yêu cầu của tôi.

### 31. Người gửi yêu cầu

Tuyến `/adoptions/[id]/requests`. Bảng màu `#C83F78`, `#EC7995`, `#F5B25D`, nền `#FFEAF1`.

- Header có tên thú cưng và tiêu đề Yêu cầu nhận nuôi. Danh sách theo trạng thái nếu dữ liệu hỗ trợ.
- Mỗi hàng có avatar, tên người gửi, thời gian và trạng thái. Chạm để xem nội dung yêu cầu trong khối mở rộng.
- Dùng `people-outline`, `time-outline`, `checkmark-circle-outline`, `close-circle-outline`. Nút xử lý chỉ dành cho chủ tin và có xác nhận theo thao tác.

### 32. Tạo tin nhận nuôi

Tuyến `/adoptions/create`. Bảng màu `#D54076`, `#F68B60`, `#F7BF5D`, nền `#FFEAF1`.

- Header ghi Đăng tin nhận nuôi. Vùng chọn và xem ảnh thú cưng nằm đầu biểu mẫu.
- Nhóm tên, loài, khu vực và mô tả theo trường hiện có. Chia rõ thông tin thú cưng và thông tin liên hệ.
- Dùng `image-outline`, `location-outline`, `document-text-outline`, `heart-outline`. Nút Đăng tin ở cuối có trạng thái đang gửi.

### 33. Sửa tin nhận nuôi

Tuyến `/adoptions/edit/[id]`. Bảng màu `#C83B70`, `#EE7F67`, `#F2B763`, nền `#FFE9F0`.

- Header có Quay lại và Lưu. Dải ảnh hiện tại cho phép xem và thay ảnh theo quyền.
- Điền sẵn thông tin, mô tả và trạng thái được phép chỉnh sửa. Dùng `create-outline`, `images-outline`, `checkmark-outline`.
- Đặt thao tác đóng tin trong menu quản lý nếu có. Giữ dữ liệu nhập khi yêu cầu lưu thất bại.

### 34. Yêu cầu của tôi

Tuyến `/my-adoptions`. Bảng màu `#C94478`, `#F08078`, `#F4B95E`, nền `#FFEAF2`.

- Header “Yêu cầu của tôi” có mô tả theo dõi tiến trình nhận nuôi. Danh sách thẻ gồm ảnh, tên thú cưng, ngày gửi và trạng thái.
- Dùng `time-outline` cho chờ phản hồi, `checkmark-circle-outline` cho đã chấp nhận và `close-circle-outline` cho đã từ chối theo dữ liệu.
- Chạm thẻ để xem tin nhận nuôi. Trạng thái trống có lối khám phá tin với `compass-outline`.

### 35. Hồ sơ sức khỏe

Tuyến `/health/pets/[petId]/records`. Bảng màu `#087F9B`, `#25B9A8`, `#6D91E6`, nền `#E1F6F2`.

- Header có ảnh nhỏ và tên thú cưng, tiêu đề Sổ sức khỏe. Dải xanh biển, ngọc và tím lam tạo cảm giác yên tâm.
- Bên dưới là dòng thời gian các lần khám. Mỗi mốc có ngày, loại khám, cơ sở và trạng thái nếu có. Nút Thêm hồ sơ ở đầu danh sách.
- Dùng `pulse-outline`, `medkit-outline`, `calendar-outline`, `add-circle-outline`. Khi trống, giải thích lợi ích của việc lưu lần khám.

### 36. Chi tiết hồ sơ sức khỏe

Tuyến `/health/pets/[petId]/records/[recordId]`. Bảng màu `#087D99`, `#25BAAA`, `#728FE0`, nền `#E1F6F2`.

- Header nhỏ có tên thú cưng và nút quay lại. Khối chính ghi tên lần khám, ngày và cơ sở.
- Chia thông tin thành các nhóm kết quả, ghi chú và tệp đính kèm khi có. Bố trí một cột dễ đọc, nhấn màu ở nhãn nhóm.
- Dùng `document-text-outline`, `calendar-outline`, `business-outline`, `create-outline`. Chỉ hiển thị nội dung cho người có quyền xem hồ sơ.

### 37. Tạo hồ sơ sức khỏe

Tuyến `/health/pets/[petId]/records/create`. Bảng màu `#087F9B`, `#2AB7A5`, `#718FDE`, nền `#E2F6F1`.

- Header ghi Thêm lần khám và tên thú cưng. Dùng ảnh nhỏ của thú cưng để xác nhận đúng hồ sơ.
- Trường tên lần khám, ngày, cơ sở và ghi chú xếp dọc theo nhóm. Các trường khác chỉ xuất hiện nếu biểu mẫu hỗ trợ.
- Dùng `medkit-outline`, `calendar-outline`, `document-text-outline`, `checkmark-outline`. Nút Lưu ở cuối và báo lỗi cạnh trường.

### 38. Sửa hồ sơ sức khỏe

Tuyến `/health/pets/[petId]/records/edit/[recordId]`. Bảng màu `#087B97`, `#2AB4A5`, `#788DDD`, nền `#E3F6F2`.

- Header gọn có Quay lại, tên lần khám và Lưu thay đổi. Dòng tên thú cưng giúp phân biệt hồ sơ.
- Điền sẵn thông tin hiện tại, chia nhóm Thời gian, Cơ sở và Ghi chú. Dùng `create-outline`, `calendar-outline`, `document-text-outline`.
- Khi thay đổi chưa lưu, xác nhận trước khi rời trang. Thông báo kết quả lưu bằng chữ và icon.

### 39. Nhắc lịch chăm sóc

Tuyến `/health/reminders`. Bảng màu `#087F9B`, `#28B9A5`, `#F2B84F`, nền `#E1F6F2`.

- Header có tiêu đề Lịch chăm sóc và dải màu xanh ngọc, vàng. Nếu có lịch sắp tới, đưa mốc gần nhất lên thẻ nổi bật.
- Nhóm Sắp tới và Đã qua theo ngày. Mỗi hàng có tên thú cưng, việc cần làm và thời gian. Nút Thêm lịch đặt cạnh tiêu đề mục.
- Dùng `calendar-outline`, `alarm-outline`, `time-outline`, `add-circle-outline`. Trạng thái luôn có nhãn chữ.

### 40. Tạo nhắc lịch

Tuyến `/health/reminders/create`. Bảng màu `#087F9B`, `#2BBBA8`, `#F1BA52`, nền `#E1F6F2`.

- Header ghi Thêm nhắc lịch. Bên dưới là lựa chọn thú cưng có ảnh nhỏ nếu đã có hồ sơ.
- Nhập tên việc, ngày và các tùy chọn thời gian hiện có. Gom ghi chú ở cuối. Dùng `calendar-outline`, `alarm-outline`, `document-text-outline`.
- Nút Lưu nhắc lịch nổi bật. Nếu chưa có thú cưng, giải thích và đưa lối tạo hồ sơ.

### 41. Sửa nhắc lịch

Tuyến `/health/reminders/edit/[id]`. Bảng màu `#087B97`, `#2AB6A8`, `#EFB454`, nền `#E2F5F1`.

- Header có tên nhắc lịch, nút quay lại và Lưu. Hiển thị thú cưng gắn với lịch.
- Điền sẵn ngày, nội dung và tùy chọn có thể sửa. Dùng `create-outline`, `calendar-outline`, `time-outline`, `checkmark-outline`.
- Thao tác xóa hoặc đổi trạng thái chỉ hiện nếu được hỗ trợ. Xác nhận trước khi xóa lịch.

### 42. Hộp thư

Tuyến `/chat`. Bảng màu `#5451C8`, `#459BF0`, `#A777DA`, nền `#ECECFF`.

- Header có tiêu đề Hộp thư, dải xanh tím và xanh trời. Ô tìm hội thoại nằm bên dưới nếu tính năng được hỗ trợ.
- Mỗi hàng gồm avatar, tên người trò chuyện, tin cuối, thời gian và dấu chưa đọc. Dùng `chatbubbles-outline`, `person-outline`, `chevron-forward`.
- Đặt hội thoại mới nhất lên đầu. Trạng thái trống dùng icon hộp thư và lời hướng dẫn mở cuộc trò chuyện từ hồ sơ.

### 43. Hội thoại

Tuyến `/chat/[id]`. Bảng màu `#5451C8`, `#479CF1`, `#A47BDC`, nền `#ECECFF`.

- Header cố định có nút quay lại, avatar và tên người trò chuyện. Chỉ hiển thị trạng thái trực tuyến khi có dữ liệu.
- Nền hội thoại có sắc tím sương nhẹ. Tin đến dùng nền sáng, tin của mình dùng chuyển sắc xanh tím đủ tương phản. Chia nhóm theo ngày.
- Ô nhập bám đáy cùng nút `send-outline`. Dùng `arrow-back`, `person-outline` và `image-outline` nếu hỗ trợ gửi ảnh. Giữ tin nhắn đọc được khi bàn phím mở.

### 44. Thông báo

Tuyến `/notifications`. Bảng màu `#5551C9`, `#489EEB`, `#F19A74`, nền `#ECEEFF`.

- Header ghi Thông báo với dải màu xanh tím và cam đào. Nhóm thông báo theo Hôm nay và Trước đó khi có thời gian.
- Mỗi hàng có icon theo loại, nội dung, thời điểm. Dùng `chatbubble-outline` cho bình luận, `heart-outline` cho tương tác và `calendar-outline` cho lịch.
- Thông báo chưa đọc có nền nhuộm và chấm trạng thái. Chạm mở đúng nội dung khi có liên kết. Đặt thao tác đánh dấu đã đọc theo khả năng hiện có.

### 45. Cài đặt

Tuyến `/settings`. Bảng màu `#C65543`, `#ED9253`, `#9B77D8`, nền `#FFF0E3`.

- Header gọn ghi Cài đặt, dải cam đào và tím ở mép. Bên dưới có thẻ tài khoản nhỏ dẫn tới sửa hồ sơ.
- Nhóm các tùy chọn hiện có thành Tài khoản, Thông báo và Hỗ trợ khi phù hợp. Mỗi hàng có icon và nhãn rõ.
- Dùng `person-outline`, `notifications-outline`, `shield-checkmark-outline`, `log-out-outline`. Đăng xuất nằm cuối và có xác nhận. Tránh hiển thị tùy chọn chưa được ứng dụng hỗ trợ.

### 46. Danh sách báo cáo

Tuyến `/reports`. Bảng màu `#C64F48`, `#EF8C54`, `#A879CF`, nền `#FFEEE3`.

- Header ghi Báo cáo của tôi, dải cam đỏ dịu và tím. Giải thích ngắn về việc theo dõi báo cáo đã gửi.
- Mỗi hàng có loại nội dung, lý do, ngày gửi và trạng thái theo dữ liệu. Dùng `flag-outline`, `time-outline`, `document-text-outline`.
- Dùng nhãn chữ và màu cho trạng thái. Khi chưa có báo cáo, hiển thị trạng thái trống gọn. Giới hạn dữ liệu theo quyền tài khoản.

### 47. Tạo báo cáo

Tuyến `/reports/create`. Bảng màu `#C64F48`, `#EB8B55`, `#A77BD2`, nền `#FFEEE4`.

- Header ghi Gửi báo cáo với nút quay lại. Nếu báo cáo từ một bài viết hoặc hồ sơ, hiển thị bản tóm tắt nội dung đang báo cáo.
- Chọn lý do rồi nhập chi tiết theo biểu mẫu hiện có. Dùng `flag-outline`, `list-outline`, `document-text-outline`.
- Nút Gửi báo cáo ở cuối, có trạng thái đang gửi và phản hồi kết quả. Hướng dẫn chỉ nhập thông tin cần thiết.

## 5. Kiểm tra khi triển khai

- Đối chiếu từng tuyến và quyền truy cập với ứng dụng. Các thành phần được đề xuất có điều kiện cần dữ liệu hoặc tính năng tương ứng.
- Kiểm tra 3 bước chào mừng trên màn hình nhỏ, chữ lớn, chế độ chưa đăng nhập và đã đăng nhập.
- Kiểm tra bìa hồ sơ với ảnh thật, ảnh thiếu và nền mặc định. Đảm bảo tên và nút vẫn đọc rõ trên mọi ảnh.
- Kiểm tra trang cửa hàng bằng câu hỏi người dùng có nhận ra đây là địa điểm chăm sóc và nơi đọc nhận xét cộng đồng hay không.
- Kiểm tra ảnh tải chậm, lỗi mạng, danh sách rỗng, bàn phím và điều hướng quay lại. Giữ độ tương phản chữ và vùng bấm đủ lớn.
