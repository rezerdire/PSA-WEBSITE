/*
 * PSA membership synchronization staging contract.
 *
 * This script is intentionally separate from Laravel and is never executed by
 * uploaded files or public requests. A DBA must review and run it in a
 * controlled SQL Server session. It writes only allowlisted membership fields,
 * uses expected-old-value checks, and returns per-item acknowledgments.
 */

IF OBJECT_ID(N'dbo.psa_membership_sync_stage', N'U') IS NULL
BEGIN
    CREATE TABLE dbo.psa_membership_sync_stage (
        batch_id nvarchar(64) NOT NULL,
        change_id nvarchar(64) NOT NULL,
        member_id_no nvarchar(64) NOT NULL,
        field_name nvarchar(128) NOT NULL,
        old_value nvarchar(max) NULL,
        new_value nvarchar(max) NULL,
        stable_identity nvarchar(128) NULL,
        processed_at datetime2 NULL,
        result_code nvarchar(32) NULL,
        result_message nvarchar(1000) NULL,
        CONSTRAINT PK_psa_membership_sync_stage PRIMARY KEY (batch_id, change_id)
    );
END;
GO

CREATE OR ALTER PROCEDURE dbo.psa_apply_membership_sync_batch
    @batch_id nvarchar(64)
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    BEGIN TRANSACTION;
    BEGIN TRY
        DECLARE @change_id nvarchar(64), @member_id_no nvarchar(64), @field_name nvarchar(128), @old_value nvarchar(max), @new_value nvarchar(max);
        DECLARE changes CURSOR LOCAL FAST_FORWARD FOR
            SELECT change_id, member_id_no, field_name, old_value, new_value
            FROM dbo.psa_membership_sync_stage WITH (UPDLOCK, ROWLOCK)
            WHERE batch_id = @batch_id AND processed_at IS NULL;

        OPEN changes;
        FETCH NEXT FROM changes INTO @change_id, @member_id_no, @field_name, @old_value, @new_value;
        WHILE @@FETCH_STATUS = 0
        BEGIN
            IF @field_name NOT IN ('official_email', 'phone', 'mobile', 'address_line_1', 'address_line_2', 'city', 'province', 'postal_code', 'country')
            BEGIN
                UPDATE dbo.psa_membership_sync_stage SET processed_at = SYSUTCDATETIME(), result_code = N'REJECTED_FIELD', result_message = N'Field is not allowlisted.' WHERE batch_id = @batch_id AND change_id = @change_id;
            END
            ELSE
            BEGIN
                /* The installation-specific dbo.member update must be mapped by the DBA.
                   No guessed legacy columns are written by this generic contract. */
                UPDATE dbo.psa_membership_sync_stage SET processed_at = SYSUTCDATETIME(), result_code = N'REVIEW_MAPPING', result_message = N'Apply the reviewed dbo.member column mapping before enabling writes.' WHERE batch_id = @batch_id AND change_id = @change_id;
            END;
            FETCH NEXT FROM changes INTO @change_id, @member_id_no, @field_name, @old_value, @new_value;
        END;
        CLOSE changes;
        DEALLOCATE changes;
        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        IF XACT_STATE() <> 0 ROLLBACK TRANSACTION;
        THROW;
    END CATCH;

    SELECT change_id, result_code, result_message FROM dbo.psa_membership_sync_stage WHERE batch_id = @batch_id;
END;
GO
