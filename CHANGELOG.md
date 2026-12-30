# 变更日志

所有显著更改都记录在此文件中。

## [1.1.0] - 2026-12-30
- 新增群组保护：`respect_locked_fields`（尊重 `glpi_lockedfields` 的 `groups_id` 字段锁，与 TicketSync 同口径）与 `protected_group_ids`（受保护保管群组 ID 白名单），命中时跳过覆盖并记 `skip_group_protected` 日志
- 配置页重构为卡片/表单组布局，补充触发规则、资产类型、群组保护与日志的逐项配置说明、协同链路与排障要点
- 配置页增加「LDAP 用户与群组治理总览」入口（Full path 插件激活时显示），并适配暗色主题对比度

## [1.0.2] - 2026-10-17
- **GLPI 12 兼容性更新**
- 适配 GLPI 12 的 hook 注册与资产类型定义
- 更新插件要求范围至 GLPI 12.0.x
- 保留 GLPI 10/11 兼容

## [1.0.1] - 2025-12-02
- 更新作者为 `KISSWAM`
- 新增开发日志 `CHANGELOG.md`
- 新增中文使用说明 `README.md`
- 未更改功能逻辑，仅元数据与文档更新

## [1.0.0] - 2025-11-xx
- 首次发布：资产在新增/更新时，按用户默认分组自动设置资产的 `groups_id`
- 支持资产类型：`Computer`、`Monitor`、`Peripheral`、`Phone`、`Printer`、`NetworkEquipment`
- 提供配置页面：可配置触发规则、启用类型与是否记录日志
- 日志输出：使用 GLPI `Toolbox::logInFile('autogroupfromuser', ...)` 记录关键行为

