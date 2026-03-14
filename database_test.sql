-- 测试数据填充

-- 插入测试活动数据
INSERT INTO `activity` (`title`, `description`, `price`, `start_time`, `end_time`, `cover_image`, `status`) VALUES
('科技博物馆研学之旅', '参观科技博物馆，了解前沿科技发展，参与互动实验，激发科学兴趣。', 199.00, '2026-04-01 09:00:00', '2026-04-01 16:00:00', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=technology%20museum%20educational%20trip&image_size=landscape_16_9', 1),
('自然探索营', '走进大自然，学习植物知识，观察野生动物，培养环保意识。', 299.00, '2026-04-15 08:00:00', '2026-04-16 17:00:00', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=nature%20exploration%20camp&image_size=landscape_16_9', 1),
('历史文化之旅', '参观历史古迹，了解传统文化，体验古代生活，增强文化自信。', 159.00, '2026-03-20 09:00:00', '2026-03-20 16:00:00', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=historical%20cultural%20tour&image_size=landscape_16_9', 0),
('艺术创作营', '学习绘画、手工制作，培养艺术细胞，发挥创意想象。', 259.00, '2026-05-01 09:00:00', '2026-05-03 17:00:00', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=art%20creation%20camp&image_size=landscape_16_9', 1),
('军事体验营', '体验军事训练，学习国防知识，培养团队精神和纪律意识。', 399.00, '2026-05-15 08:00:00', '2026-05-17 17:00:00', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=military%20experience%20camp&image_size=landscape_16_9', 1);

-- 插入测试老师数据
INSERT INTO `teacher` (`name`, `avatar`, `description`) VALUES
('张老师', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20female%20teacher%20portrait&image_size=square', '从事教育工作10年，擅长科学教育，富有爱心和耐心。'),
('李老师', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20male%20teacher%20portrait&image_size=square', '历史专业背景，知识渊博，善于激发学生学习兴趣。'),
('王老师', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20female%20teacher%20portrait%202&image_size=square', '艺术教育专家，擅长绘画和手工制作，教学经验丰富。'),
('刘老师', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20male%20teacher%20portrait%202&image_size=square', '体育教育专业，擅长户外拓展训练，注重培养学生团队精神。');

-- 插入活动老师关联数据
INSERT INTO `activity_teacher` (`activity_id`, `teacher_id`) VALUES
(1, 1),
(1, 2),
(2, 4),
(3, 2),
(4, 3),
(5, 4);

-- 插入测试用户数据
INSERT INTO `user` (`openid`, `nickname`, `avatar`, `phone`, `parent_id`, `invite_code`) VALUES
('o1234567890', '小明', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20boy%20avatar&image_size=square', '13800138001', 0, 'ABC123'),
('o0987654321', '小红', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20girl%20avatar&image_size=square', '13900139001', 1, 'DEF456'),
('o1357924680', '小华', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20boy%20avatar%202&image_size=square', '13700137001', 2, 'GHI789'),
('o2468013579', '小丽', 'https://trae-api-cn.mchost.guru/api/ide/v1/text_to_image?prompt=friendly%20girl%20avatar%202&image_size=square', '13600136001', 1, 'JKL012');

-- 插入测试订单数据
INSERT INTO `order` (`user_id`, `activity_id`, `order_no`, `amount`, `status`) VALUES
(1, 1, '202603140001', 199.00, 1),
(2, 2, '202603140002', 299.00, 1),
(3, 1, '202603140003', 199.00, 0),
(4, 4, '202603140004', 259.00, 1);

-- 插入测试保险数据
INSERT INTO `insurance` (`order_id`, `name`, `id_card`, `phone`, `policy_no`) VALUES
(1, '小明', '110101201501011234', '13800138001', 'INS202603140001'),
(2, '小红', '110101201502022345', '13900139001', 'INS202603140002'),
(3, '小华', '110101201503033456', '13700137001', 'INS202603140003'),
(4, '小丽', '110101201504044567', '13600136001', 'INS202603140004');

-- 插入测试佣金数据
INSERT INTO `commission` (`user_id`, `order_id`, `amount`, `level`, `status`) VALUES
(1, 2, 29.90, 1, 0),
(1, 3, 19.90, 1, 0),
(2, 3, 9.95, 2, 0),
(1, 4, 25.90, 1, 0);

-- 插入测试评价数据
INSERT INTO `evaluation` (`user_id`, `teacher_id`, `activity_id`, `score`, `content`, `is_liked`) VALUES
(1, 1, 1, 5, '张老师非常有耐心，讲解很详细，孩子们都很喜欢她。', 1),
(2, 4, 2, 4, '刘老师的户外教学很专业，孩子们玩得很开心。', 1),
(3, 1, 1, 5, '张老师知识渊博，能够很好地解答孩子们的问题。', 0),
(4, 3, 4, 5, '王老师的艺术课很有趣，孩子们创作了很多优秀作品。', 1);